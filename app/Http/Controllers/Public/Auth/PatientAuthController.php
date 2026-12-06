<?php

namespace App\Http\Controllers\Public\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterPatientRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PatientAuthController extends Controller
{
    public function showLogin()
    {
        return view('public.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = $credentials['email'];
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        $user = User::query()
            ->where(function ($q) use ($login) {
                $q->where('email', $login)->orWhere('phone', $login);
            })
            ->where('is_active', true)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return back()->withInput()->withErrors(['email' => 'Invalid credentials.']);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        if ($user->isPatient() || $user->patient) {
            return redirect()->intended(route('patient.dashboard'));
        }

        if ($user->isStaff()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended('/');
    }

    public function showRegister()
    {
        return view('public.auth.register');
    }

    public function register(RegisterPatientRequest $request, \App\Services\PatientIdentityService $identity)
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data, $identity) {
            $user = User::query()->create([
                'name' => trim($data['first_name'].' '.$data['last_name']),
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_PATIENT,
                'phone' => $data['phone'],
                'is_active' => true,
            ]);

            $identity->createRegisteredPatient([
                'user_id' => $user->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'cnic' => $data['cnic'] ?? null,
                'city' => 'Lahore',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('patient.dashboard')->with('success', 'Welcome to ShifaCore! Your patient account is ready.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out.');
    }
}
