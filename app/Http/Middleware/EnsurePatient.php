<?php

namespace App\Http\Middleware;

use App\Models\Patient;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePatient
{
    /**
     * Ensure the authenticated user has the patient role or a linked patient record.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        // Staff accounts must stay in the admin panel.
        if ($user->isStaff()) {
            return redirect()->route('admin.dashboard');
        }

        $isPatientRole = $user->hasRole(User::ROLE_PATIENT);
        $hasLinkedPatient = Patient::query()->where('user_id', $user->id)->exists();

        if (! $isPatientRole && ! $hasLinkedPatient) {
            abort(403, 'Patient access required.');
        }

        return $next($request);
    }
}
