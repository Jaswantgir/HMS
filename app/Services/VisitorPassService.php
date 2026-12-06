<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\NotificationLog;
use App\Models\VisitorPass;
use App\Models\VisitorPolicy;
use App\Models\VisitorPolicyException;
use App\Models\VisitorScanLog;
use App\Models\VisitorVisitSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use RuntimeException;

class VisitorPassService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected PatientIdentityService $identity,
        protected ActivityLogger $activityLogger,
    ) {}

    public function resolvePolicy(Admission $admission): ?VisitorPolicy
    {
        $wardId = $admission->ward_id;
        $wardType = $admission->ward?->ward_type;

        $policy = VisitorPolicy::query()
            ->where('is_active', true)
            ->where('ward_id', $wardId)
            ->first();

        if ($policy) {
            return $policy;
        }

        if ($wardType) {
            $policy = VisitorPolicy::query()
                ->where('is_active', true)
                ->whereNull('ward_id')
                ->where('ward_type', $wardType)
                ->first();

            if ($policy) {
                return $policy;
            }
        }

        return VisitorPolicy::query()
            ->where('is_active', true)
            ->whereNull('ward_id')
            ->whereNull('ward_type')
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function issueTemporaryPass(Admission $admission, array $data, ?int $userId = null): VisitorPass
    {
        return DB::transaction(function () use ($admission, $data, $userId) {
            $admission->loadMissing('ward');

            if (! $admission->isActive()) {
                throw new RuntimeException('Admission is not active.');
            }

            $this->assertCanIssue($admission);

            $validityHours = (int) (\App\Models\SystemSetting::getValue('visitor_pass_validity_hours', 12));

            $pass = VisitorPass::query()->create([
                'pass_number' => $this->numbers->generateVisitorPassNumber(),
                'admission_id' => $admission->id,
                'patient_id' => $admission->patient_id,
                'visitor_name' => $data['visitor_name'],
                'visitor_phone' => $data['visitor_phone'] ?? null,
                'relationship' => $data['relationship'] ?? null,
                'pass_type' => VisitorPass::TYPE_TEMPORARY,
                'qr_token' => $this->identity->generateQrToken(),
                'status' => VisitorPass::STATUS_ACTIVE,
                'valid_from' => now(),
                'valid_until' => now()->addHours(max(1, $validityHours)),
                'issued_by' => $userId,
            ]);

            $this->activityLogger->log('visitor.pass_issued', $pass, 'Temporary visitor pass issued');

            return $pass->fresh(['patient', 'admission']);
        });
    }

    public function recordEntry(string $token, ?int $userId = null, ?string $location = null): VisitorVisitSession
    {
        return DB::transaction(function () use ($token, $userId, $location) {
            $pass = VisitorPass::query()->where('qr_token', $token)->lockForUpdate()->first();

            if (! $pass) {
                $this->logScan(null, null, null, 'failed', $userId, $location, 'failure', 'Invalid visitor QR');
                throw new RuntimeException('Invalid visitor QR pass.');
            }

            if (! $pass->isActive()) {
                $this->logScan($pass, $pass->patient_id, $pass->admission_id, 'failed', $userId, $location, 'failure', 'Pass expired or revoked');
                throw new RuntimeException('Visitor pass is expired or revoked.');
            }

            $admission = Admission::query()->with('ward')->findOrFail($pass->admission_id);
            if (! $admission->isActive()) {
                throw new RuntimeException('Patient admission is not active.');
            }

            if ($pass->activeSession()) {
                $this->logScan($pass, $pass->patient_id, $pass->admission_id, 'entry', $userId, $location, 'failure', 'Already inside');
                throw new RuntimeException('Visitor already has an active entry session. Record exit first.');
            }

            $this->assertEntryAllowed($admission, $pass);

            $session = VisitorVisitSession::query()->create([
                'visitor_pass_id' => $pass->id,
                'entered_at' => now(),
                'entry_by' => $userId,
                'status' => VisitorVisitSession::STATUS_INSIDE,
            ]);

            $this->logScan($pass, $pass->patient_id, $pass->admission_id, 'entry', $userId, $location, 'success', 'Entry recorded');
            $this->activityLogger->log('visitor.entry', $session, 'Visitor entered');

            return $session->fresh(['visitorPass.patient', 'visitorPass.admission']);
        });
    }

    public function recordExit(string $token, ?int $userId = null, ?string $location = null): VisitorVisitSession
    {
        return DB::transaction(function () use ($token, $userId, $location) {
            $pass = VisitorPass::query()->where('qr_token', $token)->lockForUpdate()->first();

            if (! $pass) {
                throw new RuntimeException('Invalid visitor QR pass.');
            }

            $session = $pass->sessions()
                ->where('status', VisitorVisitSession::STATUS_INSIDE)
                ->lockForUpdate()
                ->latest('entered_at')
                ->first();

            if (! $session) {
                $this->logScan($pass, $pass->patient_id, $pass->admission_id, 'exit', $userId, $location, 'failure', 'No active entry');
                throw new RuntimeException('No active entry session for this pass.');
            }

            $session->update([
                'exited_at' => now(),
                'exit_by' => $userId,
                'status' => VisitorVisitSession::STATUS_EXITED,
            ]);

            $this->logScan($pass, $pass->patient_id, $pass->admission_id, 'exit', $userId, $location, 'success', 'Exit recorded');
            $this->activityLogger->log('visitor.exit', $session, 'Visitor exited');

            return $session->fresh(['visitorPass']);
        });
    }

    public function detectOverstays(): int
    {
        $count = 0;
        $sessions = VisitorVisitSession::query()
            ->with(['visitorPass.admission.ward'])
            ->where('status', VisitorVisitSession::STATUS_INSIDE)
            ->where('is_overstay', false)
            ->get();

        foreach ($sessions as $session) {
            $pass = $session->visitorPass;
            $admission = $pass?->admission;
            if (! $admission) {
                continue;
            }

            $policy = $this->resolvePolicy($admission);
            if (! $policy || ! $policy->overstay_alerts_enabled) {
                continue;
            }

            $limit = $pass->pass_type === VisitorPass::TYPE_PRIMARY_ATTENDANT
                ? $policy->primary_attendant_duration_minutes
                : $policy->max_visit_duration_minutes;

            if ($limit === null) {
                continue;
            }

            $exception = $this->activeException($admission, $pass);
            $limit += (int) ($exception?->extra_duration_minutes ?? 0);

            if ($session->entered_at->diffInMinutes(now()) <= $limit) {
                continue;
            }

            $session->update([
                'is_overstay' => true,
                'overstay_notified_at' => now(),
            ]);

            NotificationLog::query()->create([
                'channel' => 'database',
                'notifiable_type' => Admission::class,
                'notifiable_id' => $admission->id,
                'title' => 'Visitor Overstay Alert',
                'body' => sprintf(
                    'Visitor %s for admission %s has exceeded allowed duration.',
                    $pass->visitor_name,
                    $admission->admission_number
                ),
                'type' => 'visitor_overstay',
                'data' => [
                    'session_id' => $session->id,
                    'pass_id' => $pass->id,
                    'admission_id' => $admission->id,
                ],
                'is_read' => false,
            ]);

            $count++;
        }

        return $count;
    }

    protected function assertCanIssue(Admission $admission): void
    {
        $policy = $this->resolvePolicy($admission);
        if (! $policy) {
            return;
        }

        $exception = $this->activeException($admission, null);
        $maxTemp = $policy->max_temporary_visitors + (int) ($exception?->extra_visitors_allowed ?? 0);

        $tempCount = VisitorPass::query()
            ->where('admission_id', $admission->id)
            ->where('pass_type', VisitorPass::TYPE_TEMPORARY)
            ->where('status', VisitorPass::STATUS_ACTIVE)
            ->count();

        if ($tempCount >= $maxTemp) {
            throw new RuntimeException('Maximum temporary visitor passes reached for this admission.');
        }
    }

    protected function assertEntryAllowed(Admission $admission, VisitorPass $pass): void
    {
        $policy = $this->resolvePolicy($admission);
        if (! $policy) {
            return;
        }

        $exception = $this->activeException($admission, $pass);

        if (! ($exception?->bypass_hours) && ! $this->withinVisitingHours($policy)) {
            throw new RuntimeException('Outside visiting hours for this ward.');
        }

        $insideCount = VisitorVisitSession::query()
            ->where('status', VisitorVisitSession::STATUS_INSIDE)
            ->whereHas('visitorPass', function ($q) use ($admission) {
                $q->where('admission_id', $admission->id)
                    ->where('pass_type', VisitorPass::TYPE_TEMPORARY);
            })
            ->count();

        // Primary attendants do not count against temporary simultaneous limit
        if ($pass->pass_type === VisitorPass::TYPE_TEMPORARY) {
            $maxSim = $policy->max_simultaneous_visitors + (int) ($exception?->extra_visitors_allowed ?? 0);
            if ($insideCount >= $maxSim) {
                throw new RuntimeException('Maximum simultaneous visitors reached for this patient.');
            }
        }

        if ($pass->pass_type === VisitorPass::TYPE_PRIMARY_ATTENDANT && ! $policy->primary_attendant_allowed) {
            throw new RuntimeException('Primary attendants are not allowed under current ward policy.');
        }
    }

    protected function withinVisitingHours(VisitorPolicy $policy): bool
    {
        $hours = $policy->visiting_hours;
        if (! is_array($hours) || $hours === []) {
            return true;
        }

        $now = now();
        $time = $now->format('H:i');

        foreach (['day', 'night'] as $period) {
            if (empty($hours[$period]['start']) || empty($hours[$period]['end'])) {
                continue;
            }
            $start = $hours[$period]['start'];
            $end = $hours[$period]['end'];
            if ($start <= $end) {
                if ($time >= $start && $time <= $end) {
                    return true;
                }
            } else {
                // overnight window e.g. 20:00-06:00
                if ($time >= $start || $time <= $end) {
                    return true;
                }
            }
        }

        // If only a single start/end at root
        if (! empty($hours['start']) && ! empty($hours['end'])) {
            return $time >= $hours['start'] && $time <= $hours['end'];
        }

        return false;
    }

    protected function activeException(Admission $admission, ?VisitorPass $pass): ?VisitorPolicyException
    {
        return VisitorPolicyException::query()
            ->where(function ($q) use ($admission, $pass) {
                $q->where('admission_id', $admission->id);
                if ($pass) {
                    $q->orWhere('visitor_pass_id', $pass->id);
                }
            })
            ->where(function ($q) {
                $q->whereNull('valid_until')->orWhere('valid_until', '>', now());
            })
            ->latest()
            ->first();
    }

    protected function logScan(
        ?VisitorPass $pass,
        ?int $patientId,
        ?int $admissionId,
        string $scanType,
        ?int $userId,
        ?string $location,
        string $result,
        ?string $notes
    ): void {
        VisitorScanLog::query()->create([
            'visitor_pass_id' => $pass?->id,
            'patient_id' => $patientId,
            'admission_id' => $admissionId,
            'scan_type' => $scanType,
            'scanned_at' => now(),
            'staff_user_id' => $userId,
            'location' => $location,
            'result' => $result,
            'notes' => $notes,
            'ip_address' => Request::ip(),
        ]);
    }
}
