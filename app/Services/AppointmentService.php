<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\NotificationLog;
use App\Models\Patient;
use App\Support\SecureAccessToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class AppointmentService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected ActivityLogger $activityLogger,
        protected SlotService $slotService,
        protected PatientIdentityService $identity,
    ) {}

    public function generateAppointmentNumber(): string
    {
        return $this->numbers->generateAppointmentNumber();
    }

    public function generateQrToken(): string
    {
        return hash('sha256', Str::uuid()->toString().microtime(true));
    }

    public function generateGuestAccessToken(): string
    {
        return SecureAccessToken::generate();
    }

    /**
     * Book an appointment inside a DB transaction.
     *
     * Expected keys: doctor_id, appointment_date, appointment_time,
     * and either patient_id or guest patient fields (first_name, last_name, phone, ...).
     *
     * @param  array<string, mixed>  $data
     */
    public function bookAppointment(array $data): Appointment
    {
        return DB::transaction(function () use ($data) {
            $doctor = Doctor::query()->with(['department', 'user'])->findOrFail($data['doctor_id'] ?? null);

            $date = $data['appointment_date'] ?? null;
            $time = $this->normalizeTime($data['appointment_time'] ?? null);

            if (! $date || ! $time) {
                throw new InvalidArgumentException('Appointment date and time are required.');
            }

            $slotTaken = Appointment::query()
                ->forSlot($doctor->id, $date, $time)
                ->notCancelled()
                ->lockForUpdate()
                ->exists();

            if ($slotTaken) {
                throw new RuntimeException('This doctor already has an appointment at the selected date and time.');
            }

            $availableSlots = $this->slotService->getAvailableSlots($doctor->id, $date);
            $timeKey = substr($time, 0, 5);

            if (! $this->slotService->doctorHasScheduleOnDate($doctor->id, $date)) {
                throw new RuntimeException('This doctor is not available on the selected date.');
            }

            if ($this->slotService->doctorIsOnLeave($doctor->id, $date)) {
                throw new RuntimeException('This doctor is on leave on the selected date.');
            }

            if (! in_array($timeKey, $availableSlots, true) && ! in_array($time, $availableSlots, true)) {
                throw new RuntimeException('Selected time slot is not available.');
            }

            $isGuest = (bool) ($data['is_guest_booking'] ?? empty($data['patient_id']));
            $patient = $this->resolvePatient($data, $isGuest);

            $appointment = Appointment::query()->create([
                'appointment_number' => $this->generateAppointmentNumber(),
                'qr_token' => $this->generateQrToken(),
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'department_id' => $data['department_id'] ?? $doctor->department_id,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'appointment_type' => $data['appointment_type'] ?? 'OPD Consultation',
                'status' => Appointment::STATUS_CONFIRMED,
                'reason' => $data['reason'] ?? null,
                'clinical_notes' => $data['clinical_notes'] ?? null,
                'is_guest_booking' => $isGuest,
                'guest_access_token' => $this->generateGuestAccessToken(),
            ]);

            NotificationLog::query()->create([
                'channel' => 'database',
                'notifiable_type' => Patient::class,
                'notifiable_id' => $patient->id,
                'title' => 'Appointment Confirmed',
                'body' => sprintf(
                    'Your appointment %s with Dr. %s on %s at %s has been confirmed.',
                    $appointment->appointment_number,
                    $doctor->user?->name ?? 'your doctor',
                    $appointment->appointment_date?->format('Y-m-d') ?? $date,
                    $timeKey
                ),
                'type' => 'appointment_confirmed',
                'data' => [
                    'appointment_id' => $appointment->id,
                    'appointment_number' => $appointment->appointment_number,
                    'qr_token' => $appointment->qr_token,
                ],
                'is_read' => false,
            ]);

            $this->activityLogger->log(
                'appointment.booked',
                $appointment,
                'Appointment booked and confirmed',
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'is_guest_booking' => $isGuest,
                ]
            );

            return $appointment->fresh(['patient', 'doctor', 'department']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function resolvePatient(array $data, bool $isGuest): Patient
    {
        if (! empty($data['patient_id'])) {
            return Patient::query()->findOrFail($data['patient_id']);
        }

        $phone = $data['phone'] ?? $data['patient_phone'] ?? null;
        $firstName = $data['first_name'] ?? $data['patient_first_name'] ?? null;
        $lastName = $data['last_name'] ?? $data['patient_last_name'] ?? 'Guest';

        if (! $phone || ! $firstName) {
            throw new InvalidArgumentException('Guest booking requires patient first name and phone.');
        }

        $existing = Patient::query()
            ->where(function ($query) use ($phone, $data) {
                $query->where('phone', $phone);

                if (! empty($data['user_id'])) {
                    $query->orWhere('user_id', $data['user_id']);
                }
            })
            ->orderBy('is_guest') // prefer registered
            ->first();

        if ($existing) {
            return $this->identity->ensurePatientQr($existing);
        }

        if ($isGuest) {
            return $this->identity->createGuestPatient([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'date_of_birth' => $data['date_of_birth'] ?? now()->subYears(30)->toDateString(),
                'gender' => $data['gender'] ?? 'Other',
                'phone' => $phone,
                'email' => $data['email'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? 'Lahore',
            ]);
        }

        return $this->identity->createRegisteredPatient([
            'user_id' => $data['user_id'] ?? null,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'date_of_birth' => $data['date_of_birth'] ?? now()->subYears(30)->toDateString(),
            'gender' => $data['gender'] ?? 'Other',
            'phone' => $phone,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? 'Lahore',
            'cnic' => $data['cnic'] ?? null,
        ]);
    }

    protected function normalizeTime(?string $time): ?string
    {
        if ($time === null || $time === '') {
            return null;
        }

        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time.':00';
        }

        return $time;
    }
}
