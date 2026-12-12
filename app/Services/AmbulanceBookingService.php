<?php

namespace App\Services;

use App\Models\Ambulance;
use App\Models\AmbulanceBooking;
use App\Support\SecureAccessToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AmbulanceBookingService
{
    public function __construct(protected NumberGenerator $numbers)
    {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function book(array $data): AmbulanceBooking
    {
        return DB::transaction(function () use ($data) {
            $ambulanceId = $data['ambulance_id'] ?? null;
            $requiredType = $data['required_ambulance_type'] ?? null;

            if ($ambulanceId) {
                $ambulance = Ambulance::query()
                    ->whereKey($ambulanceId)
                    ->lockForUpdate()
                    ->first();
            } else {
                $ambulanceQuery = Ambulance::query()
                    ->active()
                    ->where('status', Ambulance::STATUS_AVAILABLE)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->lockForUpdate();

                if ($requiredType) {
                    $ambulanceQuery->where('type', $requiredType);
                }

                $ambulance = $ambulanceQuery->first();
            }

            if (! $ambulance || ! $ambulance->is_active) {
                throw ValidationException::withMessages([
                    'ambulance_id' => 'No available ambulance matches your request right now. Please try another type or call dispatch.',
                ]);
            }

            if ($ambulance->status !== Ambulance::STATUS_AVAILABLE) {
                throw ValidationException::withMessages([
                    'ambulance_id' => 'This ambulance is no longer available. Please choose another unit.',
                ]);
            }

            $booking = AmbulanceBooking::query()->create([
                'booking_number' => $this->numbers->generateAmbulanceBookingNumber(),
                'guest_access_token' => SecureAccessToken::generate(),
                'ambulance_id' => $ambulance?->id,
                'patient_name' => $data['patient_name'],
                'patient_age' => $data['patient_age'] ?? null,
                'gender' => $data['gender'] ?? null,
                'contact_number' => $data['contact_number'],
                'emergency_contact' => $data['emergency_contact'] ?? null,
                'pickup_address' => $data['pickup_address'],
                'destination_address' => $data['destination_address'],
                'emergency_type' => $data['emergency_type'] ?? null,
                'required_ambulance_type' => $data['required_ambulance_type'] ?? ($ambulance?->type),
                'booking_at' => $data['booking_at'],
                'medical_information' => $data['medical_information'] ?? null,
                'booker_name' => $data['booker_name'],
                'booker_relationship' => $data['booker_relationship'] ?? null,
                'status' => AmbulanceBooking::STATUS_PENDING,
            ]);

            if ($ambulance) {
                $ambulance->update(['status' => Ambulance::STATUS_BOOKED]);
            }

            return $booking->fresh(['ambulance']);
        });
    }

    public function updateStatus(AmbulanceBooking $booking, string $status, ?int $handledBy = null, ?string $adminNotes = null): AmbulanceBooking
    {
        if (! in_array($status, AmbulanceBooking::statuses(), true)) {
            throw ValidationException::withMessages([
                'status' => 'Invalid booking status.',
            ]);
        }

        return DB::transaction(function () use ($booking, $status, $handledBy, $adminNotes) {
            $booking = AmbulanceBooking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $previous = $booking->status;

            $payload = [
                'status' => $status,
                'handled_by' => $handledBy ?? $booking->handled_by,
            ];

            if ($adminNotes !== null) {
                $payload['admin_notes'] = $adminNotes;
            }

            if ($status === AmbulanceBooking::STATUS_DISPATCHED) {
                $payload['dispatched_at'] = now();
            }

            if ($status === AmbulanceBooking::STATUS_COMPLETED) {
                $payload['completed_at'] = now();
            }

            if ($status === AmbulanceBooking::STATUS_CANCELLED) {
                $payload['cancelled_at'] = now();
            }

            $booking->update($payload);

            $this->syncAmbulanceAvailability($booking, $previous, $status);

            return $booking->fresh(['ambulance', 'handledBy']);
        });
    }

    protected function syncAmbulanceAvailability(AmbulanceBooking $booking, string $previous, string $next): void
    {
        if (! $booking->ambulance_id) {
            return;
        }

        $ambulance = Ambulance::query()->whereKey($booking->ambulance_id)->lockForUpdate()->first();
        if (! $ambulance) {
            return;
        }

        $wasActive = in_array($previous, [
            AmbulanceBooking::STATUS_PENDING,
            AmbulanceBooking::STATUS_CONFIRMED,
            AmbulanceBooking::STATUS_DISPATCHED,
        ], true);

        $isActive = in_array($next, [
            AmbulanceBooking::STATUS_PENDING,
            AmbulanceBooking::STATUS_CONFIRMED,
            AmbulanceBooking::STATUS_DISPATCHED,
        ], true);

        if ($wasActive && ! $isActive) {
            $hasOtherActive = AmbulanceBooking::query()
                ->where('ambulance_id', $ambulance->id)
                ->where('id', '!=', $booking->id)
                ->whereIn('status', [
                    AmbulanceBooking::STATUS_PENDING,
                    AmbulanceBooking::STATUS_CONFIRMED,
                    AmbulanceBooking::STATUS_DISPATCHED,
                ])
                ->exists();

            if (! $hasOtherActive && $ambulance->status === Ambulance::STATUS_BOOKED) {
                $ambulance->update(['status' => Ambulance::STATUS_AVAILABLE]);
            }
        }

        if (! $wasActive && $isActive && $ambulance->status === Ambulance::STATUS_AVAILABLE) {
            $ambulance->update(['status' => Ambulance::STATUS_BOOKED]);
        }
    }
}
