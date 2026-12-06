<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\PatientDuplicateCandidate;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PatientIdentityService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected ActivityLogger $activityLogger,
    ) {}

    public function generateQrToken(): string
    {
        return hash('sha256', Str::uuid()->toString().microtime(true));
    }

    public function ensurePatientQr(Patient $patient): Patient
    {
        if (! $patient->qr_token) {
            $patient->update(['qr_token' => $this->generateQrToken()]);
        }

        return $patient->fresh();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createRegisteredPatient(array $data): Patient
    {
        $patient = Patient::query()->create([
            'mr_number' => $this->numbers->generateMrNumber(),
            'qr_token' => $this->generateQrToken(),
            'user_id' => $data['user_id'] ?? null,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] ?? '',
            'father_husband_name' => $data['father_husband_name'] ?? null,
            'date_of_birth' => $data['date_of_birth'],
            'gender' => $data['gender'],
            'cnic' => $data['cnic'] ?? null,
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? 'Lahore',
            'blood_group' => $data['blood_group'] ?? null,
            'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
            'allergies' => $data['allergies'] ?? null,
            'medical_history' => $data['medical_history'] ?? null,
            'is_guest' => false,
        ]);

        $this->activityLogger->log('patient.registered', $patient, 'Registered patient created', [
            'mr_number' => $patient->mr_number,
        ]);

        return $patient;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createGuestPatient(array $data): Patient
    {
        $guestRef = $this->numbers->generateGuestReference();

        $patient = Patient::query()->create([
            'mr_number' => $guestRef,
            'guest_reference' => $guestRef,
            'qr_token' => $this->generateQrToken(),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] ?? 'Guest',
            'date_of_birth' => $data['date_of_birth'] ?? now()->subYears(30)->toDateString(),
            'gender' => $data['gender'] ?? 'Other',
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? 'Lahore',
            'is_guest' => true,
        ]);

        $this->activityLogger->log('patient.guest_created', $patient, 'Guest patient created', [
            'guest_reference' => $guestRef,
        ]);

        return $patient;
    }

    /**
     * Find possible duplicate patients by phone, CNIC, or MR number.
     *
     * @return Collection<int, Patient>
     */
    public function findDuplicates(?string $phone = null, ?string $cnic = null, ?string $mrNumber = null, ?int $excludeId = null): Collection
    {
        if (! $phone && ! $cnic && ! $mrNumber) {
            return collect();
        }

        return Patient::query()
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where(function ($q) use ($phone, $cnic, $mrNumber) {
                if ($phone) {
                    $q->orWhere('phone', $phone);
                }
                if ($cnic) {
                    $q->orWhere('cnic', $cnic);
                }
                if ($mrNumber) {
                    $q->orWhere('mr_number', $mrNumber)->orWhere('guest_reference', $mrNumber);
                }
            })
            ->orderBy('is_guest')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return list<PatientDuplicateCandidate>
     */
    public function recordDuplicateCandidates(Patient $patient): array
    {
        $matches = $this->findDuplicates($patient->phone, $patient->cnic, null, $patient->id);
        $created = [];

        foreach ($matches as $match) {
            $fields = [];
            if ($patient->phone && $patient->phone === $match->phone) {
                $fields[] = 'phone';
            }
            if ($patient->cnic && $patient->cnic === $match->cnic) {
                $fields[] = 'cnic';
            }

            $candidate = PatientDuplicateCandidate::query()->updateOrCreate(
                [
                    'patient_id' => $patient->id,
                    'matched_patient_id' => $match->id,
                ],
                [
                    'match_fields' => $fields,
                    'status' => PatientDuplicateCandidate::STATUS_PENDING,
                ]
            );

            $created[] = $candidate;
        }

        return $created;
    }
}
