<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Concerns\AuthorizesPublicRecordAccess;
use App\Http\Controllers\Concerns\GeneratesQrCode;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Helpers\HmsHelper;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use App\Services\AppointmentService;
use App\Services\SlotService;
use App\Support\PhoneNumber;
use App\Support\SecureAccessToken;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    use AuthorizesPublicRecordAccess;
    use GeneratesQrCode;

    public function create(Request $request)
    {
        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $doctors = Doctor::query()
            ->with('user')
            ->where('is_available', true)
            ->get();

        $patient = null;
        if (Auth::check() && Auth::user()->patient) {
            $patient = Auth::user()->patient;
        }

        $prefill = [
            'department_id' => $request->query('department_id'),
            'doctor_id' => $request->query('doctor_id'),
        ];

        return view('public.appointment', compact('departments', 'doctors', 'patient', 'prefill'));
    }

    public function store(StoreAppointmentRequest $request, AppointmentService $appointments)
    {
        $data = $request->validated();

        if (Auth::check() && Auth::user()->patient) {
            $data['patient_id'] = Auth::user()->patient->id;
            $data['user_id'] = Auth::id();
            $data['is_guest_booking'] = false;
        } else {
            $data['is_guest_booking'] = true;

            if ($request->boolean('create_account') && ! empty($data['email'])) {
                $existing = User::query()->where('email', $data['email'])->first();
                if (! $existing) {
                    $user = User::query()->create([
                        'name' => trim($data['first_name'].' '.$data['last_name']),
                        'email' => $data['email'],
                        'password' => Hash::make(Str::random(12)),
                        'role' => User::ROLE_PATIENT,
                        'phone' => $data['phone'],
                        'is_active' => true,
                    ]);
                    $data['user_id'] = $user->id;
                }
            }
        }

        try {
            $appointment = $appointments->bookAppointment($data);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('appointments.confirmation', ['accessToken' => $appointment->guest_access_token])
            ->with('success', 'Appointment booked successfully.');
    }

    public function confirmation(string $accessToken)
    {
        $appointment = $this->findByPublicAccessToken(Appointment::class, $accessToken);
        $this->assertPatientMayAccessAppointment($appointment);

        $appointment->load(['patient', 'doctor.user', 'department']);

        $qrImageUrl = $this->qrImageDataUrl($appointment->qr_token ?? $appointment->appointment_number);
        $downloadUrl = route('appointments.confirmation.download', ['accessToken' => $appointment->guest_access_token]);

        return view('public.appointment-confirmation', compact('appointment', 'qrImageUrl', 'downloadUrl'));
    }

    public function downloadConfirmation(string $accessToken)
    {
        $appointment = $this->findByPublicAccessToken(Appointment::class, $accessToken);
        $this->assertPatientMayAccessAppointment($appointment);

        $appointment->load(['patient', 'doctor.user', 'department']);

        $payload = $appointment->qr_token ?? $appointment->appointment_number;
        $qrImageUri = $this->qrImageDataUriForPdf($payload, 220);
        $hospitalName = HmsHelper::hospitalName();
        $filename = 'appointment-'.$appointment->appointment_number.'.pdf';

        return Pdf::loadView('public.appointment-confirmation-pdf', [
            'appointment' => $appointment,
            'qrImageUri' => $qrImageUri,
            'hospitalName' => $hospitalName,
        ])
            ->setPaper('a4')
            ->download($filename);
    }

    public function slots(Request $request, SlotService $slots)
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'date' => ['required', 'date'],
        ]);

        $available = $slots->getAvailableSlots((int) $data['doctor_id'], $data['date']);

        return response()->json(['slots' => $available]);
    }

    public function doctorsByDepartment(Request $request)
    {
        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
        ]);

        $doctors = Doctor::query()
            ->with(['user', 'schedules'])
            ->where('department_id', $data['department_id'])
            ->where('is_available', true)
            ->orderBy('id')
            ->get()
            ->map(function (Doctor $d) {
                $times = $d->schedules
                    ->sortBy('start_time')
                    ->map(fn ($s) => substr((string) $s->start_time, 0, 5).'–'.substr((string) $s->end_time, 0, 5))
                    ->unique()
                    ->values()
                    ->all();

                return [
                    'id' => $d->id,
                    'name' => $d->user?->name ?? 'Doctor',
                    'specialization' => $d->specialization,
                    'availability_days' => $d->availability_days ?? [],
                    'consultation_time_slot' => $d->consultation_time_slot,
                    'available_times' => $times,
                ];
            });

        return response()->json(['doctors' => $doctors]);
    }

    public function guestLookup()
    {
        return view('public.guest-lookup', ['appointment' => null]);
    }

    public function guestLookupSubmit(Request $request)
    {
        $this->ensureGuestLookupIsNotRateLimited($request);

        $lookupType = $request->input('lookup_type', 'guest_token');
        $genericError = 'We could not find a booking with those details.';

        if ($lookupType === 'guest_token' || $request->filled('guest_access_token')) {
            $data = $request->validate([
                'guest_access_token' => ['required', 'string', 'min:32', 'max:128'],
            ]);

            if (! SecureAccessToken::isWellFormed($data['guest_access_token'])) {
                RateLimiter::hit($this->guestLookupThrottleKey($request));

                return back()->withInput()->with('error', $genericError);
            }

            $appointment = Appointment::query()
                ->with(['patient', 'doctor.user', 'department'])
                ->where('guest_access_token', $data['guest_access_token'])
                ->first();
        } else {
            $data = $request->validate([
                'appointment_number' => ['required', 'string', 'max:64'],
                'mobile' => ['required', 'string', 'max:30'],
            ]);

            if (! PhoneNumber::isComplete($data['mobile'])) {
                RateLimiter::hit($this->guestLookupThrottleKey($request));

                throw ValidationException::withMessages([
                    'mobile' => 'Enter a complete valid mobile number (at least 10 digits).',
                ]);
            }

            $appointment = Appointment::query()
                ->with(['patient', 'doctor.user', 'department'])
                ->where('appointment_number', $data['appointment_number'])
                ->first();

            $storedPhone = $appointment?->patient?->phone ?? '';

            if (! $appointment || ! PhoneNumber::matches($storedPhone, $data['mobile'])) {
                $appointment = null;
            }
        }

        RateLimiter::hit($this->guestLookupThrottleKey($request));

        if (! $appointment) {
            return back()->withInput()->with('error', $genericError);
        }

        RateLimiter::clear($this->guestLookupThrottleKey($request));

        return view('public.guest-lookup', compact('appointment'));
    }

    protected function ensureGuestLookupIsNotRateLimited(Request $request): void
    {
        $key = $this->guestLookupThrottleKey($request);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'mobile' => 'Too many lookup attempts. Please try again in '.$seconds.' seconds.',
            ])->status(429);
        }
    }

    protected function guestLookupThrottleKey(Request $request): string
    {
        return 'guest-appointment-lookup:'.$request->ip();
    }
}
