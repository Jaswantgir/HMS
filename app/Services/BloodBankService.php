<?php

namespace App\Services;

use App\Models\BloodDonation;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\BloodTransaction;
use App\Support\SecureAccessToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BloodBankService
{
    public function __construct(protected NumberGenerator $numbers)
    {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createRequest(array $data): BloodRequest
    {
        return BloodRequest::query()->create([
            'request_number' => $this->numbers->generateBloodRequestNumber(),
            'guest_access_token' => SecureAccessToken::generate(),
            'patient_name' => $data['patient_name'],
            'patient_age' => $data['patient_age'] ?? null,
            'gender' => $data['gender'] ?? null,
            'blood_group' => $data['blood_group'],
            'units_required' => $data['units_required'],
            'hospital_ward' => $data['hospital_ward'] ?? null,
            'doctor_name' => $data['doctor_name'] ?? null,
            'patient_contact' => $data['patient_contact'],
            'attendant_name' => $data['attendant_name'] ?? null,
            'attendant_contact' => $data['attendant_contact'] ?? null,
            'required_date' => $data['required_date'],
            'urgency' => $data['urgency'] ?? 'normal',
            'additional_information' => $data['additional_information'] ?? null,
            'status' => BloodRequest::STATUS_PENDING,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createDonation(array $data): BloodDonation
    {
        return BloodDonation::query()->create([
            'registration_number' => $this->numbers->generateBloodDonationNumber(),
            'guest_access_token' => SecureAccessToken::generate(),
            'donor_name' => $data['donor_name'],
            'age' => $data['age'] ?? null,
            'gender' => $data['gender'] ?? null,
            'blood_group' => $data['blood_group'],
            'contact_number' => $data['contact_number'],
            'address' => $data['address'] ?? null,
            'previous_donation' => (bool) ($data['previous_donation'] ?? false),
            'last_donation_date' => $data['last_donation_date'] ?? null,
            'preferred_donation_date' => $data['preferred_donation_date'] ?? null,
            'additional_information' => $data['additional_information'] ?? null,
            'status' => BloodDonation::STATUS_REGISTERED,
        ]);
    }

    public function updateRequestStatus(
        BloodRequest $request,
        string $status,
        ?int $handledBy = null,
        ?string $adminNotes = null
    ): BloodRequest {
        if (! in_array($status, BloodRequest::statuses(), true)) {
            throw ValidationException::withMessages(['status' => 'Invalid request status.']);
        }

        return DB::transaction(function () use ($request, $status, $handledBy, $adminNotes) {
            $request = BloodRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();

            if ($request->status === BloodRequest::STATUS_FULFILLED && $status !== BloodRequest::STATUS_FULFILLED) {
                throw ValidationException::withMessages(['status' => 'Fulfilled requests cannot be changed.']);
            }

            if ($status === BloodRequest::STATUS_FULFILLED) {
                if ($request->status === BloodRequest::STATUS_FULFILLED) {
                    return $request;
                }

                $this->issueStock(
                    bloodGroup: $request->blood_group,
                    units: (int) $request->units_required,
                    referenceType: BloodRequest::class,
                    referenceId: $request->id,
                    notes: 'Issued for blood request '.$request->request_number,
                    createdBy: $handledBy
                );

                $request->update([
                    'status' => BloodRequest::STATUS_FULFILLED,
                    'admin_notes' => $adminNotes ?? $request->admin_notes,
                    'handled_by' => $handledBy ?? $request->handled_by,
                    'fulfilled_at' => now(),
                    'approved_at' => $request->approved_at ?? now(),
                ]);

                return $request->fresh(['handledBy']);
            }

            $payload = [
                'status' => $status,
                'admin_notes' => $adminNotes ?? $request->admin_notes,
                'handled_by' => $handledBy ?? $request->handled_by,
            ];

            if ($status === BloodRequest::STATUS_APPROVED) {
                $payload['approved_at'] = now();
            }

            if ($status === BloodRequest::STATUS_REJECTED) {
                $payload['rejected_at'] = now();
            }

            $request->update($payload);

            return $request->fresh(['handledBy']);
        });
    }

    public function updateDonationStatus(
        BloodDonation $donation,
        string $status,
        ?int $handledBy = null,
        ?string $adminNotes = null,
        ?int $unitsCollected = null
    ): BloodDonation {
        if (! in_array($status, BloodDonation::statuses(), true)) {
            throw ValidationException::withMessages(['status' => 'Invalid donation status.']);
        }

        return DB::transaction(function () use ($donation, $status, $handledBy, $adminNotes, $unitsCollected) {
            $donation = BloodDonation::query()->whereKey($donation->id)->lockForUpdate()->firstOrFail();

            if ($donation->status === BloodDonation::STATUS_COMPLETED && $status !== BloodDonation::STATUS_COMPLETED) {
                throw ValidationException::withMessages(['status' => 'Completed donations cannot be changed.']);
            }

            if ($status === BloodDonation::STATUS_COMPLETED) {
                if ($donation->status === BloodDonation::STATUS_COMPLETED) {
                    return $donation;
                }

                $units = max(1, (int) ($unitsCollected ?? $donation->units_collected ?? 1));

                $this->addStock(
                    bloodGroup: $donation->blood_group,
                    units: $units,
                    type: BloodTransaction::TYPE_DONATION,
                    referenceType: BloodDonation::class,
                    referenceId: $donation->id,
                    notes: 'Verified donation '.$donation->registration_number,
                    createdBy: $handledBy
                );

                $donation->update([
                    'status' => BloodDonation::STATUS_COMPLETED,
                    'units_collected' => $units,
                    'admin_notes' => $adminNotes ?? $donation->admin_notes,
                    'handled_by' => $handledBy ?? $donation->handled_by,
                    'completed_at' => now(),
                ]);

                return $donation->fresh(['handledBy']);
            }

            $donation->update([
                'status' => $status,
                'admin_notes' => $adminNotes ?? $donation->admin_notes,
                'handled_by' => $handledBy ?? $donation->handled_by,
                'units_collected' => $unitsCollected ?? $donation->units_collected,
            ]);

            return $donation->fresh(['handledBy']);
        });
    }

    public function setStockUnits(
        BloodStock $stock,
        int $units,
        ?int $createdBy = null,
        ?string $notes = null
    ): BloodStock {
        return DB::transaction(function () use ($stock, $units, $createdBy, $notes) {
            $stock = BloodStock::query()->whereKey($stock->id)->lockForUpdate()->firstOrFail();
            $before = (int) $stock->units_available;
            $after = max(0, $units);
            $delta = $after - $before;

            $stock->update([
                'units_available' => $after,
                'last_updated_at' => now(),
            ]);

            if ($delta !== 0) {
                BloodTransaction::query()->create([
                    'blood_group' => $stock->blood_group,
                    'type' => BloodTransaction::TYPE_ADJUSTMENT,
                    'units_delta' => $delta,
                    'units_before' => $before,
                    'units_after' => $after,
                    'notes' => $notes ?: 'Manual stock adjustment',
                    'created_by' => $createdBy,
                ]);
            }

            return $stock->fresh();
        });
    }

    protected function issueStock(
        string $bloodGroup,
        int $units,
        string $referenceType,
        int $referenceId,
        ?string $notes,
        ?int $createdBy
    ): void {
        $stock = BloodStock::query()
            ->where('blood_group', $bloodGroup)
            ->lockForUpdate()
            ->first();

        if (! $stock) {
            throw ValidationException::withMessages([
                'status' => 'Blood stock record not found for '.$bloodGroup.'.',
            ]);
        }

        if ($stock->units_available < $units) {
            throw ValidationException::withMessages([
                'status' => "Insufficient {$bloodGroup} stock. Available: {$stock->units_available}, required: {$units}.",
            ]);
        }

        $before = (int) $stock->units_available;
        $after = $before - $units;

        $stock->update([
            'units_available' => $after,
            'last_updated_at' => now(),
        ]);

        BloodTransaction::query()->create([
            'blood_group' => $bloodGroup,
            'type' => BloodTransaction::TYPE_ISSUE,
            'units_delta' => -$units,
            'units_before' => $before,
            'units_after' => $after,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => $createdBy,
        ]);
    }

    protected function addStock(
        string $bloodGroup,
        int $units,
        string $type,
        string $referenceType,
        int $referenceId,
        ?string $notes,
        ?int $createdBy
    ): void {
        $stock = BloodStock::query()
            ->where('blood_group', $bloodGroup)
            ->lockForUpdate()
            ->first();

        if (! $stock) {
            $stock = BloodStock::query()->create([
                'blood_group' => $bloodGroup,
                'units_available' => 0,
                'low_stock_threshold' => 3,
                'is_active' => true,
                'last_updated_at' => now(),
            ]);
            $stock = BloodStock::query()->whereKey($stock->id)->lockForUpdate()->firstOrFail();
        }

        $before = (int) $stock->units_available;
        $after = $before + $units;

        $stock->update([
            'units_available' => $after,
            'last_updated_at' => now(),
        ]);

        BloodTransaction::query()->create([
            'blood_group' => $bloodGroup,
            'type' => $type,
            'units_delta' => $units,
            'units_before' => $before,
            'units_after' => $after,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => $createdBy,
        ]);
    }
}
