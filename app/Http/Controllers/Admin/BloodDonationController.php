<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodDonation;
use App\Services\BloodBankService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BloodDonationController extends Controller
{
    public function index(Request $request)
    {
        $donations = BloodDonation::query()
            ->with('handledBy')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('registration_number', 'like', $term)
                        ->orWhere('donor_name', 'like', $term)
                        ->orWhere('contact_number', 'like', $term)
                        ->orWhere('blood_group', 'like', $term);
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.blood-bank.donations', compact('donations'));
    }

    public function show(BloodDonation $donation)
    {
        $donation->load('handledBy');

        return view('admin.blood-bank.donation-show', compact('donation'));
    }

    public function updateStatus(Request $request, BloodDonation $donation, BloodBankService $service)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(BloodDonation::statuses())],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'units_collected' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        $service->updateDonationStatus(
            $donation,
            $data['status'],
            Auth::id(),
            $data['admin_notes'] ?? null,
            isset($data['units_collected']) ? (int) $data['units_collected'] : null
        );

        return back()->with('success', 'Donation record updated.');
    }
}
