<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::query()
            ->with(['patient', 'doctor.user', 'department'])
            ->when($request->filled('date'), fn ($q) => $q->whereDate('appointment_date', $request->date('date')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('doctor_id'), fn ($q) => $q->where('doctor_id', $request->integer('doctor_id')))
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->integer('department_id')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('appointment_number', 'like', $term)
                        ->orWhereHas('patient', fn ($p) => $p->where('first_name', 'like', $term)->orWhere('last_name', 'like', $term)->orWhere('phone', 'like', $term));
                });
            })
            ->orderByDesc('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(20)
            ->withQueryString();

        $doctors = Doctor::query()->with('user')->get();
        $departments = Department::query()->orderBy('name')->get();

        return view('admin.appointments.index', compact('appointments', 'doctors', 'departments'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor.user', 'department', 'visitLogs']);

        return view('admin.appointments.show', compact('appointment'));
    }

    public function updateStatus(Request $request, Appointment $appointment, ActivityLogger $logger)
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'max:50'],
        ]);

        $previous = $appointment->status;
        $appointment->update(['status' => $data['status']]);

        $logger->log('appointment.status_updated', $appointment, "Status changed from {$previous} to {$data['status']}");

        return back()->with('success', 'Appointment status updated.');
    }

    public function cancel(Appointment $appointment, ActivityLogger $logger)
    {
        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);
        $logger->log('appointment.cancelled', $appointment, 'Appointment cancelled by staff');

        return back()->with('success', 'Appointment cancelled.');
    }
}
