<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\MedicalReport;
use App\Models\OpdVisit;
use App\Models\Patient;
use App\Models\PatientDuplicateCandidate;
use App\Models\Prescription;
use App\Models\VisitLog;
use App\Models\VitalSign;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class PatientConversionService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected PatientIdentityService $identity,
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * Convert a guest patient in-place to a registered patient.
     *
     * @param  array<string, mixed>  $registrationData
     */
    public function convertInPlace(Patient $guest, array $registrationData, ?int $convertedBy = null): Patient
    {
        if (! $guest->is_guest) {
            throw new InvalidArgumentException('Patient is already registered.');
        }

        return DB::transaction(function () use ($guest, $registrationData, $convertedBy) {
            $guest = Patient::query()->lockForUpdate()->findOrFail($guest->id);

            $originalRef = $guest->guest_reference ?: $guest->mr_number;
            $needsPermanentMr = ! $guest->hasPermanentMr();

            $updates = [
                'first_name' => $registrationData['first_name'] ?? $guest->first_name,
                'last_name' => $registrationData['last_name'] ?? $guest->last_name,
                'father_husband_name' => $registrationData['father_husband_name'] ?? $guest->father_husband_name,
                'date_of_birth' => $registrationData['date_of_birth'] ?? $guest->date_of_birth,
                'gender' => $registrationData['gender'] ?? $guest->gender,
                'cnic' => $registrationData['cnic'] ?? $guest->cnic,
                'phone' => $registrationData['phone'] ?? $guest->phone,
                'email' => $registrationData['email'] ?? $guest->email,
                'address' => $registrationData['address'] ?? $guest->address,
                'city' => $registrationData['city'] ?? $guest->city,
                'blood_group' => $registrationData['blood_group'] ?? $guest->blood_group,
                'emergency_contact_name' => $registrationData['emergency_contact_name'] ?? $guest->emergency_contact_name,
                'emergency_contact_phone' => $registrationData['emergency_contact_phone'] ?? $guest->emergency_contact_phone,
                'allergies' => $registrationData['allergies'] ?? $guest->allergies,
                'medical_history' => $registrationData['medical_history'] ?? $guest->medical_history,
                'is_guest' => false,
                'guest_reference' => $originalRef,
                'converted_at' => now(),
                'converted_by' => $convertedBy,
            ];

            if ($needsPermanentMr) {
                $updates['mr_number'] = $this->numbers->generateMrNumber();
            }

            if (empty($guest->qr_token)) {
                $updates['qr_token'] = $this->identity->generateQrToken();
            }

            $guest->update($updates);

            $this->identity->recordDuplicateCandidates($guest->fresh());

            $this->activityLogger->log('patient.converted', $guest, 'Guest converted to registered patient', [
                'guest_reference' => $originalRef,
                'mr_number' => $guest->mr_number,
                'converted_by' => $convertedBy,
            ]);

            return $guest->fresh();
        });
    }

    /**
     * Link guest visit history into an existing registered patient and soft-retire the guest row.
     *
     * @param  array<string, mixed>  $registrationData  Optional field overlays on the target
     */
    public function linkToExisting(Patient $guest, Patient $existing, array $registrationData = [], ?int $convertedBy = null): Patient
    {
        if ($guest->id === $existing->id) {
            throw new InvalidArgumentException('Cannot link a patient to itself.');
        }

        if ($existing->is_guest) {
            throw new InvalidArgumentException('Target patient must be a registered (non-guest) record.');
        }

        return DB::transaction(function () use ($guest, $existing, $registrationData, $convertedBy) {
            $guest = Patient::query()->lockForUpdate()->findOrFail($guest->id);
            $existing = Patient::query()->lockForUpdate()->findOrFail($existing->id);

            if (! $guest->is_guest) {
                throw new RuntimeException('Source patient is not a guest.');
            }

            $this->relinkHistory($guest->id, $existing->id);

            if ($registrationData) {
                $existing->update(array_filter([
                    'father_husband_name' => $registrationData['father_husband_name'] ?? null,
                    'cnic' => $registrationData['cnic'] ?? null,
                    'email' => $registrationData['email'] ?? null,
                    'address' => $registrationData['address'] ?? null,
                    'emergency_contact_name' => $registrationData['emergency_contact_name'] ?? null,
                    'emergency_contact_phone' => $registrationData['emergency_contact_phone'] ?? null,
                    'allergies' => $registrationData['allergies'] ?? null,
                    'medical_history' => $registrationData['medical_history'] ?? null,
                ], fn ($v) => $v !== null && $v !== ''));
            }

            $this->identity->ensurePatientQr($existing);

            PatientDuplicateCandidate::query()
                ->where(function ($q) use ($guest, $existing) {
                    $q->where('patient_id', $guest->id)
                        ->orWhere('matched_patient_id', $guest->id)
                        ->orWhere(function ($inner) use ($guest, $existing) {
                            $inner->where('patient_id', $existing->id)
                                ->where('matched_patient_id', $guest->id);
                        });
                })
                ->update([
                    'status' => PatientDuplicateCandidate::STATUS_LINKED,
                    'resolved_by' => $convertedBy,
                    'resolved_at' => now(),
                ]);

            $guestRef = $guest->guest_reference ?: $guest->mr_number;
            $guest->update([
                'is_guest' => false,
                'converted_at' => now(),
                'converted_by' => $convertedBy,
                'guest_reference' => $guestRef,
            ]);
            $guest->delete(); // soft delete — history already moved

            $this->activityLogger->log('patient.linked', $existing, 'Guest history linked to existing patient', [
                'guest_patient_id' => $guest->id,
                'guest_reference' => $guestRef,
                'converted_by' => $convertedBy,
            ]);

            return $existing->fresh();
        });
    }

    protected function relinkHistory(int $fromPatientId, int $toPatientId): void
    {
        Appointment::query()->where('patient_id', $fromPatientId)->update(['patient_id' => $toPatientId]);
        OpdVisit::query()->where('patient_id', $fromPatientId)->update(['patient_id' => $toPatientId]);
        Consultation::query()->where('patient_id', $fromPatientId)->update(['patient_id' => $toPatientId]);
        Prescription::query()->where('patient_id', $fromPatientId)->update(['patient_id' => $toPatientId]);
        Admission::query()->where('patient_id', $fromPatientId)->update(['patient_id' => $toPatientId]);
        VitalSign::query()->where('patient_id', $fromPatientId)->update(['patient_id' => $toPatientId]);
        MedicalReport::query()->where('patient_id', $fromPatientId)->update(['patient_id' => $toPatientId]);
        VisitLog::query()->where('patient_id', $fromPatientId)->update(['patient_id' => $toPatientId]);
    }
}
