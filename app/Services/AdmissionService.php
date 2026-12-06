<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\Patient;
use App\Models\PatientAttendant;
use App\Models\VisitorPass;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AdmissionService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected BedAvailabilityService $beds,
        protected PatientIdentityService $identity,
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * Admit a patient. Guests are allowed — registration is not required.
     *
     * @param  array<string, mixed>  $data
     */
    public function admit(Patient $patient, array $data, ?int $userId = null): Admission
    {
        return DB::transaction(function () use ($patient, $data, $userId) {
            $bed = Bed::query()->lockForUpdate()->findOrFail($data['bed_id']);

            if (! $bed->isAvailable()) {
                throw new RuntimeException('Selected bed is not available.');
            }

            $this->identity->ensurePatientQr($patient);

            $active = Admission::query()
                ->where('patient_id', $patient->id)
                ->whereIn('admission_status', [Admission::STATUS_ADMITTED, Admission::STATUS_TRANSFERRED])
                ->exists();

            if ($active) {
                throw new RuntimeException('Patient already has an active admission.');
            }

            $admission = Admission::query()->create([
                'admission_number' => $this->numbers->generateAdmissionNumber(),
                'patient_id' => $patient->id,
                'doctor_id' => $data['doctor_id'],
                'department_id' => $data['department_id'],
                'ward_id' => $data['ward_id'] ?? $bed->ward_id,
                'bed_id' => $bed->id,
                'admission_date' => $data['admission_date'] ?? now(),
                'admission_reason' => $data['admission_reason'] ?? 'Admission',
                'admission_status' => Admission::STATUS_ADMITTED,
            ]);

            $this->beds->occupyBedOnAdmission($admission);

            $this->activityLogger->log('admission.created', $admission, 'Patient admitted', [
                'patient_id' => $patient->id,
                'is_guest' => $patient->is_guest,
                'performed_by' => $userId,
            ]);

            return $admission->fresh(['patient', 'ward', 'bed', 'doctor.user']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function registerPrimaryAttendant(Admission $admission, array $data, ?int $userId = null): PatientAttendant
    {
        return DB::transaction(function () use ($admission, $data, $userId) {
            $admission = Admission::query()->lockForUpdate()->findOrFail($admission->id);

            if (! $admission->isActive()) {
                throw new RuntimeException('Cannot add attendant to inactive admission.');
            }

            // Only one primary attendant
            PatientAttendant::query()
                ->where('admission_id', $admission->id)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);

            $token = $this->identity->generateQrToken();
            $passNumber = $this->numbers->generateAttendantPassNumber();

            $attendant = PatientAttendant::query()->create([
                'admission_id' => $admission->id,
                'patient_id' => $admission->patient_id,
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'relationship' => $data['relationship'] ?? null,
                'cnic' => $data['cnic'] ?? null,
                'is_primary' => true,
                'qr_token' => $token,
                'pass_number' => $passNumber,
                'status' => PatientAttendant::STATUS_ACTIVE,
                'valid_from' => now(),
                'valid_until' => $data['valid_until'] ?? null,
                'created_by' => $userId,
            ]);

            VisitorPass::query()->create([
                'pass_number' => $this->numbers->generateVisitorPassNumber(),
                'admission_id' => $admission->id,
                'patient_id' => $admission->patient_id,
                'attendant_id' => $attendant->id,
                'visitor_name' => $attendant->name,
                'visitor_phone' => $attendant->phone,
                'relationship' => $attendant->relationship,
                'pass_type' => VisitorPass::TYPE_PRIMARY_ATTENDANT,
                'qr_token' => $token,
                'status' => VisitorPass::STATUS_ACTIVE,
                'valid_from' => now(),
                'valid_until' => $attendant->valid_until,
                'issued_by' => $userId,
            ]);

            $this->activityLogger->log('attendant.registered', $attendant, 'Primary attendant registered');

            return $attendant->fresh();
        });
    }

    public function discharge(Admission $admission, ?string $summary = null): Admission
    {
        return DB::transaction(function () use ($admission, $summary) {
            $admission = Admission::query()->lockForUpdate()->findOrFail($admission->id);

            $admission->update([
                'admission_status' => Admission::STATUS_DISCHARGED,
                'discharge_date' => now(),
                'discharge_summary' => $summary ?? $admission->discharge_summary,
            ]);

            $this->beds->releaseBedOnDischarge($admission);

            PatientAttendant::query()
                ->where('admission_id', $admission->id)
                ->where('status', PatientAttendant::STATUS_ACTIVE)
                ->update(['status' => PatientAttendant::STATUS_EXPIRED]);

            VisitorPass::query()
                ->where('admission_id', $admission->id)
                ->where('status', VisitorPass::STATUS_ACTIVE)
                ->update(['status' => VisitorPass::STATUS_EXPIRED]);

            $this->activityLogger->log('admission.discharged', $admission, 'Patient discharged');

            return $admission->fresh();
        });
    }
}
