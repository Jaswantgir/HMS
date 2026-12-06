<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::query()->with(['user', 'department'])->orderBy('id')->paginate(15);

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $departments = Department::query()->orderBy('name')->get();
        $doctor = null;

        return view('admin.doctors.create', compact('departments', 'doctor'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
            'department_id' => ['required', 'exists:departments,id'],
            'specialization' => ['required', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'biography' => ['nullable', 'string'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'] ?? 'password',
                'role' => User::ROLE_DOCTOR,
                'department' => Department::find($data['department_id'])?->name,
                'is_active' => true,
            ]);

            Doctor::query()->create([
                'user_id' => $user->id,
                'department_id' => $data['department_id'],
                'specialization' => $data['specialization'],
                'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(4)),
                'qualification' => $data['qualification'] ?? null,
                'consultation_fee' => $data['consultation_fee'] ?? 0,
                'experience_years' => $data['experience_years'] ?? 0,
                'biography' => $data['biography'] ?? null,
                'is_available' => $request->boolean('is_available', true),
                'consultation_time_slot' => '15 mins',
            ]);
        });

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor created.');
    }

    public function edit(Doctor $doctor)
    {
        $doctor->load('user');
        $departments = Department::query()->orderBy('name')->get();

        return view('admin.doctors.edit', compact('doctor', 'departments'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($doctor->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['required', 'exists:departments,id'],
            'specialization' => ['required', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'biography' => ['nullable', 'string'],
            'is_available' => ['nullable', 'boolean'],
            'slug' => ['nullable', 'string', 'max:150', Rule::unique('doctors', 'slug')->ignore($doctor->id)],
        ]);

        $doctor->user?->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
        ]);

        $doctor->update([
            'department_id' => $data['department_id'],
            'specialization' => $data['specialization'],
            'qualification' => $data['qualification'] ?? null,
            'consultation_fee' => $data['consultation_fee'] ?? 0,
            'experience_years' => $data['experience_years'] ?? 0,
            'biography' => $data['biography'] ?? null,
            'is_available' => $request->boolean('is_available'),
            'slug' => $data['slug'] ?? $doctor->slug,
        ]);

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated.');
    }

    public function toggleAvailability(Doctor $doctor)
    {
        $doctor->update(['is_available' => ! $doctor->is_available]);

        return back()->with('success', 'Doctor availability updated.');
    }
}
