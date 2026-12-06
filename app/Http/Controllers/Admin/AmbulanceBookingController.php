<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use App\Models\AmbulanceBooking;
use App\Services\AmbulanceBookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AmbulanceBookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = AmbulanceBooking::query()
            ->with(['ambulance', 'handledBy'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('booking_number', 'like', $term)
                        ->orWhere('patient_name', 'like', $term)
                        ->orWhere('contact_number', 'like', $term);
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.ambulance-bookings.index', compact('bookings'));
    }

    public function show(AmbulanceBooking $booking)
    {
        $booking->load(['ambulance', 'handledBy']);
        $ambulances = Ambulance::query()->active()->orderBy('name')->get();

        return view('admin.ambulance-bookings.show', compact('booking', 'ambulances'));
    }

    public function updateStatus(Request $request, AmbulanceBooking $booking, AmbulanceBookingService $service)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(AmbulanceBooking::statuses())],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'ambulance_id' => ['nullable', 'integer', 'exists:ambulances,id'],
        ]);

        if (! empty($data['ambulance_id']) && (int) $data['ambulance_id'] !== (int) $booking->ambulance_id) {
            $unit = Ambulance::query()->findOrFail($data['ambulance_id']);
            if ($unit->status === Ambulance::STATUS_UNAVAILABLE) {
                return back()->withErrors(['ambulance_id' => 'Cannot assign an unavailable ambulance.']);
            }
            $booking->update(['ambulance_id' => $unit->id]);
        }

        $service->updateStatus(
            $booking->fresh(),
            $data['status'],
            Auth::id(),
            $data['admin_notes'] ?? null
        );

        return back()->with('success', 'Booking status updated.');
    }
}
