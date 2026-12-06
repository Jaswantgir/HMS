<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\HospitalAvailability;
use Illuminate\Support\Facades\DB;

class BedAvailabilityService
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * Recalculate hospital_availability rows from live bed inventory
     * (skips rows with is_manual_override = true).
     */
    public function syncHospitalAvailabilityFromBeds(): void
    {
        $beds = Bed::query()->with('ward')->get();

        $metrics = [
            'emergency_beds' => [
                'label' => 'Emergency Beds',
                'total' => 0,
                'available' => 0,
            ],
            'icu_beds' => [
                'label' => 'ICU Beds',
                'total' => 0,
                'available' => 0,
            ],
            'general_ward' => [
                'label' => 'General Ward Beds',
                'total' => 0,
                'available' => 0,
            ],
            'private_rooms' => [
                'label' => 'Private Rooms',
                'total' => 0,
                'available' => 0,
            ],
            'ventilators' => [
                'label' => 'Ventilators',
                'total' => 0,
                'available' => 0,
            ],
        ];

        foreach ($beds as $bed) {
            $wardType = strtolower((string) ($bed->ward?->ward_type ?? ''));
            $wardName = strtolower((string) ($bed->ward?->name ?? ''));
            $isAvailable = $bed->status === Bed::STATUS_AVAILABLE;

            if ($bed->is_private || str_contains($wardType, 'private')) {
                $metrics['private_rooms']['total']++;
                if ($isAvailable) {
                    $metrics['private_rooms']['available']++;
                }
            } elseif (str_contains($wardType, 'icu') || str_contains($wardName, 'icu')) {
                $metrics['icu_beds']['total']++;
                if ($isAvailable) {
                    $metrics['icu_beds']['available']++;
                }
            } elseif (str_contains($wardType, 'emergency') || str_contains($wardName, 'emergency') || str_contains($wardName, 'ed')) {
                $metrics['emergency_beds']['total']++;
                if ($isAvailable) {
                    $metrics['emergency_beds']['available']++;
                }
            } else {
                $metrics['general_ward']['total']++;
                if ($isAvailable) {
                    $metrics['general_ward']['available']++;
                }
            }

            if ($bed->has_ventilator) {
                $metrics['ventilators']['total']++;
                if ($isAvailable) {
                    $metrics['ventilators']['available']++;
                }
            }
        }

        foreach ($metrics as $resourceType => $data) {
            $existing = HospitalAvailability::query()->firstOrNew(['resource_type' => $resourceType]);

            if ($existing->exists && $existing->is_manual_override) {
                continue;
            }

            $existing->fill([
                'label' => $data['label'],
                'total' => $data['total'],
                'available' => $data['available'],
                'status' => HospitalAvailability::deriveStatus($data['total'], $data['available']),
                'last_confirmed_at' => now(),
                'is_manual_override' => false,
            ])->save();
        }
    }

    public function occupyBedOnAdmission(Admission $admission): Bed
    {
        return DB::transaction(function () use ($admission) {
            $bed = Bed::query()->lockForUpdate()->findOrFail($admission->bed_id);
            $bed->markOccupied();

            $this->activityLogger->log(
                'bed.occupied',
                $bed,
                'Bed occupied on admission',
                ['admission_id' => $admission->id]
            );

            $this->syncHospitalAvailabilityFromBeds();

            return $bed->fresh();
        });
    }

    public function releaseBedOnDischarge(Admission $admission): Bed
    {
        return DB::transaction(function () use ($admission) {
            $bed = Bed::query()->lockForUpdate()->findOrFail($admission->bed_id);
            $bed->markAvailable();

            if ($admission->admission_status !== Admission::STATUS_DISCHARGED) {
                $admission->update([
                    'admission_status' => Admission::STATUS_DISCHARGED,
                    'discharge_date' => $admission->discharge_date ?? now(),
                ]);
            }

            $this->activityLogger->log(
                'bed.released',
                $bed,
                'Bed released on discharge',
                ['admission_id' => $admission->id]
            );

            $this->syncHospitalAvailabilityFromBeds();

            return $bed->fresh();
        });
    }

    public function transferBed(Admission $admission, Bed $toBed): Admission
    {
        return DB::transaction(function () use ($admission, $toBed) {
            $fromBed = Bed::query()->lockForUpdate()->findOrFail($admission->bed_id);
            $target = Bed::query()->lockForUpdate()->findOrFail($toBed->id);

            if (! $target->isAvailable()) {
                throw new \RuntimeException('Target bed is not available.');
            }

            $fromBed->markAvailable();
            $target->markOccupied();

            $admission->update([
                'ward_id' => $target->ward_id,
                'bed_id' => $target->id,
                'admission_status' => Admission::STATUS_TRANSFERRED,
            ]);

            $this->syncHospitalAvailabilityFromBeds();

            return $admission->fresh(['bed', 'ward']);
        });
    }
}
