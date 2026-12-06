<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $patient = Auth::user()->patient;
        abort_unless($patient, 404);

        return view('patient.profile.edit', compact('patient'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $patient = $user->patient;
        abort_unless($patient, 404);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'cnic' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'blood_group' => ['nullable', 'string', 'max:5'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'allergies' => ['nullable', 'string', 'max:1000'],
            'medical_history' => ['nullable', 'string', 'max:2000'],
        ]);

        $patient->update($data);

        $user->update([
            'name' => trim($data['first_name'].' '.$data['last_name']),
            'phone' => $data['phone'],
            'email' => $data['email'] ?: $user->email,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
