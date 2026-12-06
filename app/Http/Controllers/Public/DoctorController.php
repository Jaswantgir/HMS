<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $departmentFilter = $request->integer('department_id') ?: $request->integer('department');

        $doctors = Doctor::query()
            ->with(['user', 'department'])
            ->when($departmentFilter, fn ($q) => $q->where('department_id', $departmentFilter))
            ->where('is_available', true)
            ->orderBy('id')
            ->get();

        return view('public.doctors', [
            'doctors' => $doctors,
            'departments' => $departments,
            'selectedDepartmentId' => $departmentFilter ?: null,
        ]);
    }

    public function show(string $slugOrId)
    {
        $doctor = Doctor::query()
            ->with(['user', 'department', 'schedules'])
            ->where(function ($q) use ($slugOrId) {
                $q->where('slug', $slugOrId);

                if (ctype_digit($slugOrId)) {
                    $q->orWhere('id', (int) $slugOrId);
                }
            })
            ->firstOrFail();

        return view('public.doctor-profile', compact('doctor'));
    }
}
