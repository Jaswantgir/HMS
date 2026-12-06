<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\PatientQrScanLog;
use App\Models\VisitorPass;
use Illuminate\Support\Facades\Request;
use RuntimeException;

class UnifiedQrScanService
{
    public function __construct(
        protected QrCheckInService $appointmentQr,
        protected OpdWorkflowService $opd,
        protected VisitorPassService $visitors,
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * Resolve opaque QR token to appointment, patient, or visitor pass.
     *
     * @return array{type:string,entity:mixed,payload:array<string,mixed>}
     */
    public function resolve(string $token): array
    {
        $appointment = Appointment::query()
            ->with(['patient', 'doctor.user', 'department'])
            ->where(function ($q) use ($token) {
                $q->where('qr_token', $token)->orWhere('appointment_number', $token);
            })
            ->first();

        if ($appointment) {
            return [
                'type' => 'appointment',
                'entity' => $appointment,
                'payload' => [
                    'appointment_number' => $appointment->appointment_number,
                    'status' => $appointment->status,
                    'patient' => $appointment->patient?->full_name,
                    'patient_id' => $appointment->patient_id,
                    'mr_number' => $appointment->patient?->mr_number,
                    'is_guest' => (bool) $appointment->patient?->is_guest,
                    'doctor' => $appointment->doctor?->user?->name,
                    'date' => $appointment->appointment_date?->toDateString(),
                    'time' => substr((string) $appointment->appointment_time, 0, 5),
                ],
            ];
        }

        $patient = Patient::query()->where('qr_token', $token)->first();
        if ($patient) {
            $activeAdmission = Admission::query()
                ->with(['ward', 'bed'])
                ->where('patient_id', $patient->id)
                ->whereIn('admission_status', [Admission::STATUS_ADMITTED, Admission::STATUS_TRANSFERRED])
                ->latest('admission_date')
                ->first();

            $todayAppt = Appointment::query()
                ->with(['doctor.user'])
                ->where('patient_id', $patient->id)
                ->whereDate('appointment_date', now()->toDateString())
                ->whereNotIn('status', [Appointment::STATUS_CANCELLED])
                ->latest('appointment_time')
                ->first();

            return [
                'type' => 'patient',
                'entity' => $patient,
                'payload' => [
                    'patient' => $patient->full_name,
                    'patient_id' => $patient->id,
                    'mr_number' => $patient->mr_number,
                    'is_guest' => (bool) $patient->is_guest,
                    'phone' => $patient->phone,
                    'gender' => $patient->gender,
                    'current_appointment' => $todayAppt ? [
                        'number' => $todayAppt->appointment_number,
                        'status' => $todayAppt->status,
                        'doctor' => $todayAppt->doctor?->user?->name,
                        'qr_token' => $todayAppt->qr_token,
                    ] : null,
                    'active_admission' => $activeAdmission ? [
                        'number' => $activeAdmission->admission_number,
                        'ward' => $activeAdmission->ward?->name,
                        'bed' => $activeAdmission->bed?->bed_number,
                        'status' => $activeAdmission->admission_status,
                    ] : null,
                ],
            ];
        }

        $pass = VisitorPass::query()
            ->with(['patient', 'admission.ward'])
            ->where('qr_token', $token)
            ->first();

        if ($pass) {
            return [
                'type' => 'visitor',
                'entity' => $pass,
                'payload' => [
                    'pass_number' => $pass->pass_number,
                    'visitor_name' => $pass->visitor_name,
                    'pass_type' => $pass->pass_type,
                    'status' => $pass->status,
                    'patient' => $pass->patient?->full_name,
                    'mr_number' => $pass->patient?->mr_number,
                    'admission' => $pass->admission?->admission_number,
                    'ward' => $pass->admission?->ward?->name,
                    'inside' => (bool) $pass->activeSession(),
                ],
            ];
        }

        throw new RuntimeException('Unrecognized QR token.');
    }

    /**
     * @return array<string, mixed>
     */
    public function process(string $token, string $action, ?int $userId = null, ?string $location = null): array
    {
        $resolved = $this->resolve($token);
        $type = $resolved['type'];

        if ($type === 'appointment') {
            /** @var Appointment $appointment */
            $appointment = $resolved['entity'];

            if ($action === 'identify') {
                return ['success' => true, 'type' => $type, 'message' => 'Appointment identified.', 'data' => $resolved['payload']];
            }

            $appointment = $action === 'check_out'
                ? $this->appointmentQr->checkOut($appointment->qr_token, $userId)
                : $this->appointmentQr->checkIn($appointment->qr_token, $userId);

            if ($action === 'check_in') {
                $this->opd->enqueueFromAppointment($appointment);
            }

            $resolved = $this->resolve($appointment->qr_token);

            return [
                'success' => true,
                'type' => 'appointment',
                'message' => $action === 'check_out' ? 'Patient checked out.' : 'Patient checked in and added to OPD queue.',
                'data' => $resolved['payload'],
            ];
        }

        if ($type === 'patient') {
            /** @var Patient $patient */
            $patient = $resolved['entity'];

            PatientQrScanLog::query()->create([
                'patient_id' => $patient->id,
                'scan_type' => $action === 'check_in' ? 'check_in' : ($action === 'check_out' ? 'check_out' : 'identify'),
                'scanned_at' => now(),
                'staff_user_id' => $userId,
                'location' => $location,
                'result' => 'success',
                'ip_address' => Request::ip(),
            ]);

            // If patient has today's appointment, check in via appointment QR
            if (in_array($action, ['check_in', 'check_out'], true) && ! empty($resolved['payload']['current_appointment']['qr_token'])) {
                return $this->process($resolved['payload']['current_appointment']['qr_token'], $action, $userId, $location);
            }

            return [
                'success' => true,
                'type' => 'patient',
                'message' => 'Patient identified.',
                'data' => $resolved['payload'],
            ];
        }

        if ($type === 'visitor') {
            /** @var VisitorPass $pass */
            $pass = $resolved['entity'];

            if ($action === 'identify') {
                return ['success' => true, 'type' => $type, 'message' => 'Visitor pass identified.', 'data' => $resolved['payload']];
            }

            if ($action === 'check_in' || $action === 'entry') {
                $session = $this->visitors->recordEntry($pass->qr_token, $userId, $location);

                return [
                    'success' => true,
                    'type' => 'visitor',
                    'message' => 'Visitor entry recorded.',
                    'data' => array_merge($resolved['payload'], [
                        'entered_at' => $session->entered_at?->toDateTimeString(),
                        'inside' => true,
                    ]),
                ];
            }

            if ($action === 'check_out' || $action === 'exit') {
                $session = $this->visitors->recordExit($pass->qr_token, $userId, $location);

                return [
                    'success' => true,
                    'type' => 'visitor',
                    'message' => 'Visitor exit recorded.',
                    'data' => array_merge($resolved['payload'], [
                        'exited_at' => $session->exited_at?->toDateTimeString(),
                        'inside' => false,
                    ]),
                ];
            }
        }

        throw new RuntimeException('Unsupported QR action.');
    }
}
