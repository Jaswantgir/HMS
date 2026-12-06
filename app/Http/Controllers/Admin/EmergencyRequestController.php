<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmergencyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmergencyRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = EmergencyRequest::query()
            ->with(['department', 'handledBy'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.emergency-requests.index', compact('requests'));
    }

    public function show(EmergencyRequest $emergencyRequest)
    {
        $emergencyRequest->load(['department', 'handledBy']);

        return view('admin.emergency-requests.show', ['request' => $emergencyRequest]);
    }

    public function updateStatus(Request $request, EmergencyRequest $emergencyRequest)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,under_review,accepted,rejected,patient_arrived,completed'],
            'staff_notes' => ['nullable', 'string'],
        ]);

        $emergencyRequest->update([
            'status' => $data['status'],
            'staff_notes' => $data['staff_notes'] ?? $emergencyRequest->staff_notes,
            'handled_by' => Auth::id(),
        ]);

        return back()->with('success', 'Emergency request updated.');
    }
}
