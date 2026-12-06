<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Redirect authenticated users to the appropriate portal dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isStaff()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isPatient() || $user->patient) {
            return redirect()->route('patient.dashboard');
        }

        return redirect('/');
    }
}
