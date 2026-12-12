{{--
  Guest appointment lookup
  Expected variables:
    $appointment — Appointment|null (when a successful lookup result is passed back)
    (Form posts to controller; validation errors via $errors / session flash)
--}}
@extends('layouts.public')

@section('title', 'Find My Booking')
@section('meta_description', 'Retrieve your ShifaCore Hospital appointment using your secure guest access token, or appointment number with full mobile number.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Find My Booking',
    'subtitle' => 'Look up a guest or registered OPD appointment without signing in.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Find Booking'],
    ],
])

<section class="section">
    <div class="container">
        <div class="row justify-content-center g-4">
            <div class="col-lg-6">
                <div class="sc-card p-4">
                    <h3 class="h5 text-medical mb-3"><i class="fa-solid fa-key me-2"></i>Search by Access Token</h3>
                    <p class="text-muted small">Recommended. Paste the private access token from your confirmation page or PDF.</p>
                    <form method="POST" action="{{ url('/appointments/lookup') }}">
                        @csrf
                        <input type="hidden" name="lookup_type" value="guest_token">
                        <div class="mb-3">
                            <label for="guest_access_token" class="form-label">Guest Access Token <span class="text-danger">*</span></label>
                            <input type="text" name="guest_access_token" id="guest_access_token" class="form-control"
                                   placeholder="Paste your guest token" value="{{ old('guest_access_token') }}" required autocomplete="off">
                        </div>
                        <button type="submit" class="btn btn-medical w-100">Retrieve with Token</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sc-card p-4">
                    <h3 class="h5 text-medical mb-3"><i class="fa-solid fa-magnifying-glass me-2"></i>Search by Appointment + Mobile</h3>
                    <p class="text-muted small">Requires the full appointment number and the complete mobile number used at booking (minimum 10 digits).</p>
                    <form method="POST" action="{{ url('/appointments/lookup') }}">
                        @csrf
                        <input type="hidden" name="lookup_type" value="number_mobile">
                        <div class="mb-3">
                            <label for="appointment_number" class="form-label">Appointment Number <span class="text-danger">*</span></label>
                            <input type="text" name="appointment_number" id="appointment_number" class="form-control"
                                   placeholder="e.g. APP-2026-001" value="{{ old('appointment_number') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                            <input type="tel" name="mobile" id="mobile" class="form-control"
                                   placeholder="+92 3XX XXXXXXX" value="{{ old('mobile') }}" required>
                            @error('mobile')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-outline-medical w-100">Find Appointment</button>
                    </form>
                </div>
            </div>
        </div>

        @if (!empty($appointment))
            <div class="row justify-content-center mt-4">
                <div class="col-lg-8">
                    <div class="sc-card p-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <h3 class="h5 text-medical mb-0">Appointment Found</h3>
                            <span class="badge bg-primary">{{ $appointment->status ?? 'Scheduled' }}</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="small text-muted">Number</div>
                                <strong>{{ $appointment->appointment_number }}</strong>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">When</div>
                                <strong>
                                    {{ \Illuminate\Support\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                                    at
                                    {{ \Illuminate\Support\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                </strong>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Doctor</div>
                                <strong>{{ $appointment->doctor->user->name ?? 'Consultant' }}</strong>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Department</div>
                                <strong>{{ $appointment->department->name ?? '—' }}</strong>
                            </div>
                            <div class="col-12">
                                <div class="small text-muted">Patient</div>
                                <strong>{{ $appointment->patient->first_name ?? '' }} {{ $appointment->patient->last_name ?? '' }}</strong>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('appointments.confirmation', ['accessToken' => $appointment->guest_access_token]) }}" class="btn btn-sm btn-medical">View Full Confirmation</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="text-center mt-5">
            <p class="text-muted mb-2">Need a new visit?</p>
            <a href="{{ url('/appointments/book') }}" class="btn btn-outline-medical">Book Appointment</a>
        </div>
    </div>
</section>
@endsection
