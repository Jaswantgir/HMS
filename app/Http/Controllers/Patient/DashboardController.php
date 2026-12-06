<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $patient = Auth::user()->patient;

        if (! $patient) {
            return redirect('/')->with('error', 'No patient profile linked to this account.');
        }

        $upcoming = Appointment::query()
            ->with(['doctor.user', 'department'])
            ->where('patient_id', $patient->id)
            ->whereDate('appointment_date', '>=', today())
            ->where('status', '!=', Appointment::STATUS_CANCELLED)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(5)
            ->get();

        $recent = Appointment::query()
            ->with(['doctor.user', 'department'])
            ->where('patient_id', $patient->id)
            ->latest()
            ->take(5)
            ->get();

        return view('patient.dashboard.index', compact('patient', 'upcoming', 'recent'));
    }
}
