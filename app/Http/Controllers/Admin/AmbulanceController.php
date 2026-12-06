<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AmbulancePrearrival;
use App\Services\NumberGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AmbulanceController extends Controller
{
    public function index(Request $request)
    {
        $ambulances = AmbulancePrearrival::query()
            ->with(['submittedBy', 'handledBy'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.ambulances.index', compact('ambulances'));
    }

    public function create()
    {
        return view('admin.ambulances.create');
    }

    public function store(Request $request, NumberGenerator $numbers)
    {
        $data = $request->validate([
            'patient_name' => ['nullable', 'string', 'max:150'],
            'patient_reference' => ['nullable', 'string', 'max:100'],
            'emergency_condition' => ['required', 'string'],
            'required_specialist' => ['nullable', 'string', 'max:150'],
            'required_facility' => ['nullable', 'string', 'max:100'],
            'estimated_arrival' => ['required', 'date'],
            'ambulance_contact' => ['required', 'string', 'max:50'],
        ]);

        AmbulancePrearrival::query()->create([
            ...$data,
            'reference_number' => $numbers->generateAmbulanceReference(),
            'status' => AmbulancePrearrival::STATUS_INCOMING,
            'submitted_by' => Auth::id(),
        ]);

        return redirect()->route('admin.ambulances.index')->with('success', 'Ambulance pre-arrival logged.');
    }

    public function updateStatus(Request $request, AmbulancePrearrival $prearrival)
    {
        $data = $request->validate([
            'status' => ['required', 'in:incoming,acknowledged,preparing,ready,arrived,completed,cancelled'],
            'staff_notes' => ['nullable', 'string'],
        ]);

        $prearrival->update([
            'status' => $data['status'],
            'staff_notes' => $data['staff_notes'] ?? $prearrival->staff_notes,
            'handled_by' => Auth::id(),
        ]);

        return back()->with('success', 'Ambulance status updated.');
    }

    public function confirmReadiness(AmbulancePrearrival $prearrival)
    {
        $prearrival->update([
            'readiness_confirmed' => true,
            'status' => AmbulancePrearrival::STATUS_READY,
            'handled_by' => Auth::id(),
        ]);

        return back()->with('success', 'Hospital readiness confirmed for ambulance arrival.');
    }
}
