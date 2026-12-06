<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bed;
use App\Models\Ward;
use App\Services\BedAvailabilityService;
use Illuminate\Http\Request;

class BedController extends Controller
{
    public function index(Request $request)
    {
        $beds = Bed::query()
            ->with('ward')
            ->when($request->filled('ward_id'), fn ($q) => $q->where('ward_id', $request->integer('ward_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderBy('bed_number')
            ->paginate(25)
            ->withQueryString();

        $wards = Ward::query()->orderBy('name')->get();

        return view('admin.beds.index', compact('beds', 'wards'));
    }

    public function create()
    {
        $wards = Ward::query()->orderBy('name')->get();
        $bed = null;

        return view('admin.beds.create', compact('wards', 'bed'));
    }

    public function store(Request $request, BedAvailabilityService $availability)
    {
        $data = $request->validate([
            'ward_id' => ['required', 'exists:wards,id'],
            'bed_number' => ['required', 'string', 'max:50'],
            'bed_code' => ['nullable', 'string', 'max:50', 'unique:beds,bed_code'],
            'status' => ['required', 'in:Available,Occupied,Reserved,Maintenance'],
            'daily_charge' => ['nullable', 'numeric', 'min:0'],
            'has_ventilator' => ['nullable', 'boolean'],
            'is_private' => ['nullable', 'boolean'],
        ]);

        Bed::query()->create([
            ...$data,
            'bed_code' => $data['bed_code'] ?? $data['bed_number'],
            'has_ventilator' => $request->boolean('has_ventilator'),
            'is_private' => $request->boolean('is_private'),
            'daily_charge' => $data['daily_charge'] ?? 0,
        ]);

        $availability->syncHospitalAvailabilityFromBeds();

        return redirect()->route('admin.beds.index')->with('success', 'Bed created.');
    }

    public function edit(Bed $bed)
    {
        $wards = Ward::query()->orderBy('name')->get();

        return view('admin.beds.edit', compact('bed', 'wards'));
    }

    public function update(Request $request, Bed $bed, BedAvailabilityService $availability)
    {
        $data = $request->validate([
            'ward_id' => ['required', 'exists:wards,id'],
            'bed_number' => ['required', 'string', 'max:50'],
            'bed_code' => ['nullable', 'string', 'max:50', 'unique:beds,bed_code,'.$bed->id],
            'status' => ['required', 'in:Available,Occupied,Reserved,Maintenance'],
            'daily_charge' => ['nullable', 'numeric', 'min:0'],
            'has_ventilator' => ['nullable', 'boolean'],
            'is_private' => ['nullable', 'boolean'],
        ]);

        $bed->update([
            ...$data,
            'has_ventilator' => $request->boolean('has_ventilator'),
            'is_private' => $request->boolean('is_private'),
        ]);

        $availability->syncHospitalAvailabilityFromBeds();

        return redirect()->route('admin.beds.index')->with('success', 'Bed updated.');
    }

    public function updateStatus(Request $request, Bed $bed, BedAvailabilityService $availability)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Available,Occupied,Reserved,Maintenance'],
        ]);

        $bed->update(['status' => $data['status']]);
        $availability->syncHospitalAvailabilityFromBeds();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $bed->status]);
        }

        return back()->with('success', 'Bed status updated.');
    }

    public function destroy(Bed $bed, BedAvailabilityService $availability)
    {
        $bed->delete();
        $availability->syncHospitalAvailabilityFromBeds();

        return redirect()->route('admin.beds.index')->with('success', 'Bed deleted.');
    }
}
