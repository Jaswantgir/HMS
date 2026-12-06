<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prescription;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::query()
            ->with(['patient', 'doctor.user', 'items'])
            ->latest()
            ->paginate(20);

        return view('admin.prescriptions.index', compact('prescriptions'));
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['patient', 'doctor.user', 'items', 'consultation']);

        return view('admin.prescriptions.show', compact('prescription'));
    }
}
