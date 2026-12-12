<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Appointment;
use App\Models\User;
use App\Support\SecureAccessToken;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait AuthorizesPublicRecordAccess
{
    /**
     * Resolve a public record by its unguessable access token, or abort 404.
     *
     * @template T of Model
     *
     * @param  class-string<T>  $modelClass
     * @return T
     */
    protected function findByPublicAccessToken(string $modelClass, string $accessToken, string $column = 'guest_access_token'): Model
    {
        if (! SecureAccessToken::isWellFormed($accessToken)) {
            abort(404);
        }

        $record = $modelClass::query()
            ->where($column, $accessToken)
            ->first();

        if (! $record) {
            abort(404);
        }

        return $record;
    }

    /**
     * Logged-in patients may only view their own appointments via public URLs.
     * Guests and staff with a valid token are allowed. Fail closed with 404
     * so existence is not leaked.
     */
    protected function assertPatientMayAccessAppointment(Appointment $appointment): void
    {
        $user = Auth::user();

        if (! $user || $user->role !== User::ROLE_PATIENT) {
            return;
        }

        $patient = $user->patient;

        if (! $patient || (int) $appointment->patient_id !== (int) $patient->id) {
            abort(404);
        }
    }
}
