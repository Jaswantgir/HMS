{{--
  Single-page appointment booking form
  Expected: $departments, $doctors, $patient, $prefill
--}}
@extends('layouts.public')

@section('title', 'Book Appointment')
@section('meta_description', 'Book an OPD appointment online at ShifaCore Hospital, Lahore. Complete the form in one step.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Book an Appointment',
    'subtitle' => 'Complete the form below to schedule your consultation. Guests and registered patients are both welcome.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Book Appointment'],
    ],
])

@php
    $fullName = old('full_name');
    if ($fullName === null && ($patient ?? null)) {
        $fullName = trim(($patient->first_name ?? '').' '.($patient->last_name ?? ''));
    }
    $ageValue = old('age');
    if ($ageValue === null && !empty($patient?->date_of_birth)) {
        $ageValue = \Illuminate\Support\Carbon::parse($patient->date_of_birth)->age;
    }
@endphp

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                @if ($patient ?? null)
                    <div class="alert alert-success d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-check"></i>
                        <div>Welcome back, <strong>{{ $patient->first_name }} {{ $patient->last_name }}</strong>. Your details have been prefilled.</div>
                    </div>
                @else
                    <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span><i class="fa-solid fa-circle-info me-1 text-medical"></i> Booking as a guest? You can still continue. Have an account?
                            <a href="{{ url('/login') }}">Sign in</a> to prefill your profile.</span>
                        <a href="{{ url('/register') }}" class="btn btn-sm btn-outline-medical">Create Account</a>
                    </div>
                @endif

                <div class="sc-card p-4 p-md-5 booking-form-card" id="booking-form">
                    <form method="POST" action="{{ url('/appointments/book') }}" id="appointment-booking-form" novalidate>
                        @csrf

                        <div class="booking-form-section">
                            <h2 class="booking-form-heading">Patient Information</h2>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="full_name" class="form-label">Patient Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="full_name" id="full_name" class="form-control" required
                                           placeholder="Enter patient full name"
                                           value="{{ $fullName }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control" required
                                           placeholder="example@email.com"
                                           value="{{ old('email', $patient->email ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" id="phone" class="form-control" required
                                           placeholder="+92 3XX XXXXXXX"
                                           value="{{ old('phone', $patient->phone ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                                    <input type="number" name="age" id="age" class="form-control" required min="1" max="120"
                                           placeholder="Enter age in years"
                                           value="{{ $ageValue }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                                    <select name="gender" id="gender" class="form-select" required>
                                        <option value="">Please select</option>
                                        @foreach (['Male', 'Female', 'Other'] as $g)
                                            <option value="{{ $g }}" @selected(old('gender', $patient->gender ?? '') === $g)>{{ $g }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="booking-form-section">
                            <h2 class="booking-form-heading">Appointment Information</h2>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="department_id" class="form-label">Select Department <span class="text-danger">*</span></label>
                                    <select name="department_id" id="department_id" class="form-select" required>
                                        <option value="">Please select</option>
                                        @foreach (($departments ?? []) as $department)
                                            <option value="{{ $department->id }}" @selected(old('department_id', $prefill['department_id'] ?? request('department_id')) == $department->id)>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="doctor_id" class="form-label">Select Doctor <span class="text-danger">*</span></label>
                                    <select name="doctor_id" id="doctor_id" class="form-select"
                                            data-doctors-url="{{ url('/api/public/doctors') }}"
                                            required>
                                        <option value="">Please select</option>
                                        @foreach (($doctors ?? []) as $doc)
                                            <option value="{{ $doc->id }}"
                                                    data-department-id="{{ $doc->department_id }}"
                                                    data-availability-days="{{ e(json_encode($doc->availability_days ?? [])) }}"
                                                    @selected(old('doctor_id', $prefill['doctor_id'] ?? request('doctor_id')) == $doc->id)>
                                                {{ $doc->user->name ?? 'Doctor' }} — {{ $doc->specialization }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div id="doctor-availability-hint" class="small text-medical mt-2 d-none"></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="appointment_date" class="form-label">Select Appointment Date <span class="text-danger">*</span></label>
                                    <input type="date" name="appointment_date" id="appointment_date" class="form-control"
                                           min="{{ date('Y-m-d') }}" value="{{ old('appointment_date') }}" required>
                                    <div class="form-text">Choose a date that matches the selected doctor’s available days.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="appointment_type" class="form-label">Appointment Type <span class="text-danger">*</span></label>
                                    <select name="appointment_type" id="appointment_type" class="form-select" required>
                                        <option value="">Please select</option>
                                        <option value="In-Person" @selected(old('appointment_type', 'In-Person') === 'In-Person')>In-Person</option>
                                        <option value="Online" @selected(old('appointment_type') === 'Online')>Online</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Select Available Time Slot <span class="text-danger">*</span></label>
                                    <input type="hidden" name="appointment_time" id="appointment_time" value="{{ old('appointment_time') }}" required>
                                    <div id="slots-container" class="slots-box"
                                         data-slots-url="{{ url('/api/public/slots') }}">
                                        <p class="text-muted mb-0">Select a doctor and date to load available slots.</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="reason" class="form-label">Reason for Appointment <span class="text-danger">*</span></label>
                                    <textarea name="reason" id="reason" class="form-control" rows="3" required
                                              placeholder="Describe the reason for consultation">{{ old('reason') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label for="clinical_notes" class="form-label">Additional Message <span class="text-muted">(Optional)</span></label>
                                    <textarea name="clinical_notes" id="clinical_notes" class="form-control" rows="3"
                                              placeholder="Any additional details for the care team">{{ old('clinical_notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="booking-form-actions text-center">
                            <button type="submit" class="btn btn-medical btn-lg px-5">
                                <i class="fa-solid fa-calendar-check me-2"></i>Confirm Appointment
                            </button>
                        </div>
                    </form>
                </div>

                <p class="small text-muted text-center mt-3 mb-0">
                    By booking you agree to our <a href="{{ url('/terms') }}">Terms of Use</a> and <a href="{{ url('/privacy') }}">Privacy Policy</a>.
                    For urgent medical emergencies dial <a href="tel:+9242111911911">+92 42 111 911 911</a>.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
