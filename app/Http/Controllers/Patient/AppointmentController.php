<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Concerns\GeneratesQrCode;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    use GeneratesQrCode;

    public function index(Request $request)
    {
        $patient = Auth::user()->patient;
        abort_unless($patient, 404);

        $upcoming = Appointment::query()
            ->with(['doctor.user', 'department'])
            ->where('patient_id', $patient->id)
            ->whereDate('appointment_date', '>=', today())
            ->where('status', '!=', Appointment::STATUS_CANCELLED)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10, ['*'], 'upcoming_page');

        $history = Appointment::query()
            ->with(['doctor.user', 'department'])
            ->where('patient_id', $patient->id)
            ->where(function ($q) {
                $q->whereDate('appointment_date', '<', today())
                    ->orWhereIn('status', [
                        Appointment::STATUS_COMPLETED,
                        Appointment::STATUS_CANCELLED,
                        Appointment::STATUS_NO_SHOW,
                    ]);
            })
            ->orderByDesc('appointment_date')
            ->paginate(10, ['*'], 'history_page');

        return view('patient.appointments.index', compact('upcoming', 'history'));
    }

    public function show(Appointment $appointment)
    {
        $patient = Auth::user()->patient;
        abort_unless($patient && $appointment->patient_id === $patient->id, 403);

        $appointment->load(['doctor.user', 'department', 'patient']);
        $qrImageUrl = $this->qrImageDataUrl($appointment->qr_token ?? $appointment->appointment_number);

        return view('patient.appointments.show', compact('appointment', 'qrImageUrl'));
    }
}
