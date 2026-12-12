<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Concerns\AuthorizesPublicRecordAccess;
use App\Http\Controllers\Controller;
use App\Models\BloodDonation;
use App\Models\BloodRequest;
use App\Models\BloodStock;
use App\Models\HospitalService;
use App\Services\BloodBankService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BloodBankController extends Controller
{
    use AuthorizesPublicRecordAccess;

    public function show()
    {
        $service = HospitalService::query()
            ->active()
            ->where('slug', 'blood-bank')
            ->firstOrFail();

        $stocks = BloodStock::query()
            ->active()
            ->get()
            ->sortBy(fn (BloodStock $s) => array_search($s->blood_group, BloodStock::GROUPS, true))
            ->values();

        $summary = [
            'total_groups' => $stocks->count(),
            'available_units' => $stocks->sum('units_available'),
            'unavailable_groups' => $stocks->filter(fn (BloodStock $s) => $s->units_available <= 0)->count(),
            'total_donations' => BloodDonation::query()->count(),
        ];

        return view('public.services.blood-bank', compact('service', 'stocks', 'summary'));
    }

    public function storeRequest(Request $request, BloodBankService $bloodBank)
    {
        HospitalService::query()->active()->where('slug', 'blood-bank')->firstOrFail();

        $data = $request->validate([
            'patient_name' => ['required', 'string', 'max:150'],
            'patient_age' => ['required', 'integer', 'min:0', 'max:120'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'blood_group' => ['required', Rule::in(BloodStock::GROUPS)],
            'units_required' => ['required', 'integer', 'min:1', 'max:20'],
            'hospital_ward' => ['required', 'string', 'max:150'],
            'doctor_name' => ['required', 'string', 'max:150'],
            'patient_contact' => ['required', 'string', 'max:30'],
            'attendant_name' => ['required', 'string', 'max:150'],
            'attendant_contact' => ['required', 'string', 'max:30'],
            'required_date' => ['required', 'date', 'after_or_equal:today'],
            'urgency' => ['required', 'in:normal,emergency'],
            'additional_information' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking = $bloodBank->createRequest($data);

        return redirect()
            ->route('services.blood-bank.request.confirmation', ['accessToken' => $booking->guest_access_token])
            ->with('success', 'Blood request submitted successfully.');
    }

    public function requestConfirmation(string $accessToken)
    {
        $bloodRequest = $this->findByPublicAccessToken(BloodRequest::class, $accessToken);
        $service = HospitalService::query()->active()->where('slug', 'blood-bank')->first();

        return view('public.services.blood-bank-request-confirmation', [
            'request' => $bloodRequest,
            'service' => $service,
        ]);
    }

    public function storeDonation(Request $request, BloodBankService $bloodBank)
    {
        HospitalService::query()->active()->where('slug', 'blood-bank')->firstOrFail();

        $data = $request->validate([
            'donor_name' => ['required', 'string', 'max:150'],
            'age' => ['required', 'integer', 'min:18', 'max:65'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'blood_group' => ['required', Rule::in(BloodStock::GROUPS)],
            'contact_number' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'previous_donation' => ['required', 'in:0,1'],
            'last_donation_date' => ['nullable', 'date', 'before_or_equal:today'],
            'preferred_donation_date' => ['required', 'date', 'after_or_equal:today'],
            'additional_information' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['previous_donation'] = (bool) $data['previous_donation'];

        $donation = $bloodBank->createDonation($data);

        return redirect()
            ->route('services.blood-bank.donation.confirmation', ['accessToken' => $donation->guest_access_token])
            ->with('success', 'Donation registration submitted successfully.');
    }

    public function donationConfirmation(string $accessToken)
    {
        $donation = $this->findByPublicAccessToken(BloodDonation::class, $accessToken);
        $service = HospitalService::query()->active()->where('slug', 'blood-bank')->first();

        return view('public.services.blood-bank-donation-confirmation', compact('donation', 'service'));
    }
}
