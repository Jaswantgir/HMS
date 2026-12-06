<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HospitalAvailability;
use App\Services\BedAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    public function index(BedAvailabilityService $beds)
    {
        try {
            $beds->syncHospitalAvailabilityFromBeds();
        } catch (\Throwable) {
            // ignore
        }

        $items = HospitalAvailability::query()->orderBy('label')->get();

        return view('admin.availability.index', compact('items'));
    }

    public function update(Request $request, HospitalAvailability $availability)
    {
        $data = $request->validate([
            'total' => ['required', 'integer', 'min:0'],
            'available' => ['required', 'integer', 'min:0'],
            'status' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:255'],
            'is_manual_override' => ['nullable', 'boolean'],
        ]);

        $available = min((int) $data['available'], (int) $data['total']);

        $availability->update([
            'total' => $data['total'],
            'available' => $available,
            'status' => $data['status'] ?? HospitalAvailability::deriveStatus((int) $data['total'], $available),
            'notes' => $data['notes'] ?? null,
            'is_manual_override' => $request->boolean('is_manual_override', true),
            'updated_by' => Auth::id(),
            'last_confirmed_at' => now(),
        ]);

        return back()->with('success', 'Availability updated.');
    }

    public function sync(BedAvailabilityService $beds)
    {
        HospitalAvailability::query()->update(['is_manual_override' => false]);
        $beds->syncHospitalAvailabilityFromBeds();

        return back()->with('success', 'Availability synced from live bed inventory.');
    }
}
