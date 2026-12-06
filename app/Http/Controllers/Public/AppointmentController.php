<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Concerns\GeneratesQrCode;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use App\Helpers\HmsHelper;
use App\Services\AppointmentService;
use App\Services\SlotService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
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
            ->route('appointments.confirmation', $appointment)
            ->with('success', 'Appointment booked successfully.');
    }

    public function confirmation(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor.user', 'department']);

        $qrImageUrl = $this->qrImageDataUrl($appointment->qr_token ?? $appointment->appointment_number);
        $downloadUrl = route('appointments.confirmation.download', $appointment);

        return view('public.appointment-confirmation', compact('appointment', 'qrImageUrl', 'downloadUrl'));
    }

    public function downloadConfirmation(Appointment $appointment)
    {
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
        $lookupType = $request->input('lookup_type', 'number_mobile');

        if ($lookupType === 'guest_token') {
            $data = $request->validate([
                'guest_access_token' => ['required', 'string'],
            ]);

            $appointment = Appointment::query()
                ->with(['patient', 'doctor.user', 'department'])
                ->where('guest_access_token', $data['guest_access_token'])
                ->first();
        } else {
            $data = $request->validate([
                'appointment_number' => ['required', 'string'],
                'mobile' => ['required', 'string'],
            ]);

            $mobileDigits = preg_replace('/\D+/', '', $data['mobile']) ?? '';
            // Compare on the significant local tail (Pakistan mobiles are 10 digits after leading 0/92).
            $mobileTail = strlen($mobileDigits) >= 10
                ? substr($mobileDigits, -10)
                : $mobileDigits;

            $appointment = Appointment::query()
                ->with(['patient', 'doctor.user', 'department'])
                ->where('appointment_number', $data['appointment_number'])
                ->whereHas('patient', function ($q) use ($data, $mobileDigits, $mobileTail) {
                    $q->where(function ($phoneQuery) use ($data, $mobileDigits, $mobileTail) {
                        $phoneQuery->where('phone', $data['mobile'])
                            ->orWhere('phone', 'like', '%'.$mobileDigits.'%');

                        if ($mobileTail !== '') {
                            $phoneQuery->orWhereRaw(
                                "REPLACE(REPLACE(REPLACE(REPLACE(phone, '+', ''), '-', ''), ' ', ''), '(', '') LIKE ?",
                                ['%'.$mobileTail.'%']
                            );
                        }
                    });
                })
                ->first();
        }

        if (! $appointment) {
            return back()->withInput()->with('error', 'No appointment found with the provided details.');
        }

        return view('public.guest-lookup', compact('appointment'));
    }
}
