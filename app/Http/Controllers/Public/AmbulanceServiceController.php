<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Concerns\AuthorizesPublicRecordAccess;
use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use App\Models\AmbulanceBooking;
use App\Models\HospitalService;
use App\Services\AmbulanceBookingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AmbulanceServiceController extends Controller
{
    use AuthorizesPublicRecordAccess;

    public function show()
    {
        $service = HospitalService::query()
            ->active()
            ->where('slug', 'ambulance')
            ->firstOrFail();

        $ambulances = Ambulance::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $summary = [
            'total' => $ambulances->count(),
            'available' => $ambulances->where('status', Ambulance::STATUS_AVAILABLE)->count(),
            'unavailable' => $ambulances->where('status', Ambulance::STATUS_UNAVAILABLE)->count(),
            'booked' => $ambulances->where('status', Ambulance::STATUS_BOOKED)->count(),
        ];

        return view('public.services.ambulance', compact('service', 'ambulances', 'summary'));
    }

    public function store(Request $request, AmbulanceBookingService $bookings)
    {
        HospitalService::query()
            ->active()
            ->where('slug', 'ambulance')
            ->firstOrFail();

        $request->merge([
            'ambulance_id' => $request->filled('ambulance_id') ? $request->integer('ambulance_id') : null,
        ]);

        $data = $request->validate([
            'ambulance_id' => [
                'nullable',
                'integer',
                Rule::exists('ambulances', 'id')->where(fn ($q) => $q->where('is_active', true)->where('status', Ambulance::STATUS_AVAILABLE)),
            ],
            'patient_name' => ['required', 'string', 'max:150'],
            'patient_age' => ['required', 'integer', 'min:0', 'max:120'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'contact_number' => ['required', 'string', 'max:30'],
            'emergency_contact' => ['required', 'string', 'max:30'],
            'pickup_address' => ['required', 'string', 'max:500'],
            'destination_address' => ['required', 'string', 'max:500'],
            'emergency_type' => ['required', 'string', 'max:100'],
            'required_ambulance_type' => ['required', 'string', 'max:100'],
            'booking_at' => ['required', 'date', 'after_or_equal:today'],
            'medical_information' => ['nullable', 'string', 'max:2000'],
            'booker_name' => ['required', 'string', 'max:150'],
            'booker_relationship' => ['required', 'string', 'max:100'],
        ]);

        $booking = $bookings->book($data);

        return redirect()
            ->route('services.ambulance.confirmation', ['accessToken' => $booking->guest_access_token])
            ->with('success', 'Ambulance booking submitted successfully.');
    }

    public function confirmation(string $accessToken)
    {
        $booking = $this->findByPublicAccessToken(AmbulanceBooking::class, $accessToken);
        $booking->load('ambulance');

        $service = HospitalService::query()
            ->active()
            ->where('slug', 'ambulance')
            ->first();

        return view('public.services.ambulance-confirmation', compact('booking', 'service'));
    }
}
