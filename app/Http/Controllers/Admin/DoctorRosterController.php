<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorRosterController extends Controller
{
    public function index()
    {
        $doctors = Doctor::query()->with(['user', 'schedules', 'leaves'])->orderBy('id')->get();
        $schedules = DoctorSchedule::query()->with('doctor.user')->orderBy('day_of_week')->get();
        $leaves = DoctorLeave::query()->with('doctor.user')->latest()->paginate(15);

        return view('admin.rosters.index', compact('doctors', 'schedules', 'leaves'));
    }

    public function storeSchedule(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'day_of_week' => ['required', 'string', 'max:20'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'slot_duration_mins' => ['nullable', 'integer', 'min:5', 'max:120'],
        ]);

        DoctorSchedule::query()->create([
            ...$data,
            'slot_duration_mins' => $data['slot_duration_mins'] ?? 15,
        ]);

        return back()->with('success', 'Schedule added.');
    }

    public function updateSchedule(Request $request, DoctorSchedule $schedule)
    {
        $data = $request->validate([
            'day_of_week' => ['required', 'string', 'max:20'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'slot_duration_mins' => ['nullable', 'integer', 'min:5', 'max:120'],
        ]);

        $schedule->update([
            ...$data,
            'slot_duration_mins' => $data['slot_duration_mins'] ?? 15,
        ]);

        return back()->with('success', 'Schedule updated.');
    }

    public function destroySchedule(DoctorSchedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Schedule removed.');
    }

    public function storeLeave(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
        ]);

        DoctorLeave::query()->create([
            ...$data,
            'status' => $data['status'] ?? DoctorLeave::STATUS_APPROVED,
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Leave recorded.');
    }

    public function updateLeave(Request $request, DoctorLeave $leave)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $leave->update([
            ...$data,
            'approved_by' => $data['status'] === DoctorLeave::STATUS_APPROVED ? Auth::id() : $leave->approved_by,
        ]);

        return back()->with('success', 'Leave updated.');
    }

    public function destroyLeave(DoctorLeave $leave)
    {
        $leave->delete();

        return back()->with('success', 'Leave deleted.');
    }
}
