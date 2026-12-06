<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\OpdVisit;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\VitalSign;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OpdWorkflowService
{
    public function __construct(
        protected NumberGenerator $numbers,
        protected ActivityLogger $activityLogger,
    ) {}

    public function enqueueFromAppointment(Appointment $appointment): OpdVisit
    {
        return DB::transaction(function () use ($appointment) {
            $existing = OpdVisit::query()
                ->where('appointment_id', $appointment->id)
                ->first();

            if ($existing) {
                return $existing;
            }

            $visit = OpdVisit::query()->create([
                'token_number' => $this->numbers->generateOpdToken(),
                'patient_id' => $appointment->patient_id,
                'doctor_id' => $appointment->doctor_id,
                'department_id' => $appointment->department_id,
                'appointment_id' => $appointment->id,
                'visit_date' => $appointment->appointment_date?->toDateString() ?? now()->toDateString(),
                'queue_status' => OpdVisit::STATUS_WAITING,
                'priority' => 1,
            ]);

            $this->activityLogger->log('opd.enqueued', $visit, 'Patient added to OPD queue', [
                'appointment_id' => $appointment->id,
            ]);

            return $visit;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array<string, mixed>>  $medicines
     * @param  array<string, mixed>  $vitals
     */
    public function saveConsultation(OpdVisit $visit, array $data, array $medicines = [], array $vitals = [], ?int $userId = null, bool $complete = false): Consultation
    {
        return DB::transaction(function () use ($visit, $data, $medicines, $vitals, $userId, $complete) {
            $visit = OpdVisit::query()->lockForUpdate()->findOrFail($visit->id);

            $consultation = Consultation::query()->updateOrCreate(
                ['opd_visit_id' => $visit->id],
                [
                    'patient_id' => $visit->patient_id,
                    'doctor_id' => $visit->doctor_id,
                    'chief_complaint' => $data['chief_complaint'] ?? null,
                    'symptoms' => $data['symptoms'] ?? null,
                    'examination_notes' => $data['examination_notes'] ?? null,
                    'diagnosis' => $data['diagnosis'] ?? null,
                    'treatment_plan' => $data['treatment_plan'] ?? null,
                    'clinical_notes' => $data['clinical_notes'] ?? null,
                    'follow_up_date' => $data['follow_up_date'] ?? null,
                    'status' => $complete ? Consultation::STATUS_COMPLETED : Consultation::STATUS_DRAFT,
                    'completed_at' => $complete ? now() : null,
                ]
            );

            if ($vitals) {
                VitalSign::query()->updateOrCreate(
                    ['consultation_id' => $consultation->id],
                    [
                        'patient_id' => $visit->patient_id,
                        'opd_visit_id' => $visit->id,
                        'recorded_by_user_id' => $userId ?? auth()->id(),
                        'blood_pressure' => $vitals['blood_pressure'] ?? null,
                        'heart_rate' => $vitals['heart_rate'] ?? $vitals['pulse'] ?? null,
                        'temperature' => $vitals['temperature'] ?? null,
                        'weight' => $vitals['weight'] ?? null,
                        'respiratory_rate' => $vitals['respiratory_rate'] ?? null,
                        'oxygen_saturation' => $vitals['oxygen_saturation'] ?? null,
                        'notes' => $vitals['notes'] ?? null,
                    ]
                );
            }

            if ($medicines !== []) {
                $prescription = Prescription::query()->updateOrCreate(
                    ['consultation_id' => $consultation->id],
                    [
                        'patient_id' => $visit->patient_id,
                        'doctor_id' => $visit->doctor_id,
                        'instructions' => $data['prescription_instructions'] ?? null,
                    ]
                );

                $prescription->items()->delete();
                foreach ($medicines as $med) {
                    if (empty($med['medicine_name'])) {
                        continue;
                    }
                    PrescriptionItem::query()->create([
                        'prescription_id' => $prescription->id,
                        'medicine_name' => $med['medicine_name'],
                        'dosage' => $med['dosage'] ?? '-',
                        'frequency' => $med['frequency'] ?? '-',
                        'duration' => $med['duration'] ?? '-',
                        'instructions' => $med['instructions'] ?? null,
                    ]);
                }
            }

            $visit->update([
                'queue_status' => $complete ? OpdVisit::STATUS_COMPLETED : OpdVisit::STATUS_IN_CONSULTATION,
            ]);

            $this->activityLogger->log(
                $complete ? 'consultation.completed' : 'consultation.saved',
                $consultation,
                $complete ? 'Consultation completed' : 'Consultation draft saved'
            );

            return $consultation->fresh(['prescriptions.items', 'vitalSigns', 'patient', 'doctor']);
        });
    }

    public function startConsultation(OpdVisit $visit): OpdVisit
    {
        if ($visit->queue_status === OpdVisit::STATUS_COMPLETED) {
            throw new RuntimeException('OPD visit already completed.');
        }

        $visit->update(['queue_status' => OpdVisit::STATUS_IN_CONSULTATION]);

        return $visit->fresh();
    }
}
