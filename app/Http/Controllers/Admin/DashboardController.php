<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AmbulancePrearrival;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\EmergencyRequest;
use App\Models\Patient;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();
        $todayAppointments = Appointment::query()->whereDate('appointment_date', today())->count();
        $checkedIn = Appointment::query()
            ->whereDate('appointment_date', today())
            ->where('status', Appointment::STATUS_CHECKED_IN)
            ->count();
        $pending = Appointment::query()
            ->whereDate('appointment_date', today())
            ->whereIn('status', [Appointment::STATUS_SCHEDULED, Appointment::STATUS_CONFIRMED])
            ->count();

        $availableBeds = Bed::query()->where('status', Bed::STATUS_AVAILABLE)->count();
        $occupiedBeds = Bed::query()->where('status', Bed::STATUS_OCCUPIED)->count();

        $emergencyRequests = EmergencyRequest::query()
            ->whereIn('status', [EmergencyRequest::STATUS_NEW, EmergencyRequest::STATUS_UNDER_REVIEW, EmergencyRequest::STATUS_ACCEPTED])
            ->count();

        $incomingAmbulances = AmbulancePrearrival::query()
            ->whereIn('status', [
                AmbulancePrearrival::STATUS_INCOMING,
                AmbulancePrearrival::STATUS_ACKNOWLEDGED,
                AmbulancePrearrival::STATUS_PREPARING,
                AmbulancePrearrival::STATUS_READY,
            ])
            ->count();

        $availableDoctors = Doctor::query()->where('is_available', true)->count();

        $recentActivity = ActivityLog::query()->with('user')->latest()->take(10)->get();

        $todaysList = Appointment::query()
            ->with(['patient', 'doctor.user', 'department'])
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->take(8)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalPatients',
            'todayAppointments',
            'checkedIn',
            'pending',
            'availableBeds',
            'occupiedBeds',
            'emergencyRequests',
            'incomingAmbulances',
            'availableDoctors',
            'recentActivity',
            'todaysList'
        ));
    }
}
