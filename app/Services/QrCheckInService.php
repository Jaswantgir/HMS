<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\VisitLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use RuntimeException;

class QrCheckInService
{
    public function __construct(
        protected ActivityLogger $activityLogger,
        protected OpdWorkflowService $opd,
    ) {}

    public function checkIn(string $token, ?int $userId = null): Appointment
    {
        return DB::transaction(function () use ($token, $userId) {
            $appointment = Appointment::query()
                ->where('qr_token', $token)
                ->lockForUpdate()
                ->first();

            if (! $appointment) {
                throw new RuntimeException('Invalid QR token.');
            }

            if ($appointment->appointment_date?->toDateString() !== now()->toDateString()) {
                $this->logScanFailed($appointment, $userId, 'Appointment date does not match today.');
                throw new RuntimeException('Check-in is only allowed on the appointment date.');
            }

            if ($appointment->status === Appointment::STATUS_CANCELLED) {
                $this->logScanFailed($appointment, $userId, 'Appointment is cancelled.');
                throw new RuntimeException('Cannot check in a cancelled appointment.');
            }

            if ($appointment->status === Appointment::STATUS_COMPLETED) {
                $this->logScanFailed($appointment, $userId, 'Appointment already completed.');
                throw new RuntimeException('Appointment is already completed.');
            }

            if ($appointment->checked_in_at !== null || $appointment->status === Appointment::STATUS_CHECKED_IN) {
                $this->logScanFailed($appointment, $userId, 'Duplicate check-in attempt.');
                throw new RuntimeException('Patient is already checked in.');
            }

            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => Appointment::STATUS_CHECKED_IN,
                'checked_in_at' => now(),
                'checked_in_by' => $userId,
            ]);

            VisitLog::query()->create([
                'appointment_id' => $appointment->id,
                'patient_id' => $appointment->patient_id,
                'action' => VisitLog::ACTION_CHECK_IN,
                'previous_status' => $previousStatus,
                'new_status' => Appointment::STATUS_CHECKED_IN,
                'occurred_at' => now(),
                'performed_by' => $userId,
                'station' => 'reception',
                'notes' => 'QR check-in successful',
                'ip_address' => Request::ip(),
            ]);

            $this->opd->enqueueFromAppointment($appointment);

            $this->activityLogger->log(
                'appointment.check_in',
                $appointment,
                'Patient checked in via QR',
                ['token' => $token, 'performed_by' => $userId]
            );

            return $appointment->fresh(['patient', 'doctor', 'department', 'opdVisit']);
        });
    }

    public function checkOut(string $token, ?int $userId = null): Appointment
    {
        return DB::transaction(function () use ($token, $userId) {
            $appointment = Appointment::query()
                ->where('qr_token', $token)
                ->lockForUpdate()
                ->first();

            if (! $appointment) {
                throw new RuntimeException('Invalid QR token.');
            }

            if ($appointment->appointment_date?->toDateString() !== now()->toDateString()) {
                $this->logScanFailed($appointment, $userId, 'Appointment date does not match today.');
                throw new RuntimeException('Check-out is only allowed on the appointment date.');
            }

            if ($appointment->checked_in_at === null && $appointment->status !== Appointment::STATUS_CHECKED_IN
                && $appointment->status !== Appointment::STATUS_IN_CONSULTATION) {
                $this->logScanFailed($appointment, $userId, 'Patient has not checked in.');
                throw new RuntimeException('Patient must be checked in before check-out.');
            }

            if ($appointment->checked_out_at !== null || $appointment->status === Appointment::STATUS_COMPLETED) {
                $this->logScanFailed($appointment, $userId, 'Duplicate check-out attempt.');
                throw new RuntimeException('Patient is already checked out.');
            }

            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => Appointment::STATUS_COMPLETED,
                'checked_out_at' => now(),
                'checked_out_by' => $userId,
            ]);

            VisitLog::query()->create([
                'appointment_id' => $appointment->id,
                'patient_id' => $appointment->patient_id,
                'action' => VisitLog::ACTION_CHECK_OUT,
                'previous_status' => $previousStatus,
                'new_status' => Appointment::STATUS_COMPLETED,
                'occurred_at' => now(),
                'performed_by' => $userId,
                'station' => 'reception',
                'notes' => 'QR check-out successful',
                'ip_address' => Request::ip(),
            ]);

            $this->activityLogger->log(
                'appointment.check_out',
                $appointment,
                'Patient checked out via QR',
                ['token' => $token, 'performed_by' => $userId]
            );

            return $appointment->fresh(['patient', 'doctor', 'department']);
        });
    }

    protected function logScanFailed(Appointment $appointment, ?int $userId, string $notes): void
    {
        VisitLog::query()->create([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'action' => VisitLog::ACTION_SCAN_FAILED,
            'previous_status' => $appointment->status,
            'new_status' => $appointment->status,
            'occurred_at' => now(),
            'performed_by' => $userId,
            'station' => 'reception',
            'notes' => $notes,
            'ip_address' => Request::ip(),
        ]);
    }
}
