{{--
  Public emergency request form
  Expected variables:
    $departments — Collection of Department (optional specialty preference)
--}}
@extends('layouts.public')

@section('title', 'Emergency Request')
@section('meta_description', 'Submit an emergency pre-arrival request to ShifaCore Hospital, Lahore so our ED team can prepare.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Emergency Request',
    'subtitle' => 'Notify our Emergency Department before arrival so we can ready the appropriate team and facilities.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Emergency', 'url' => url('/emergency')],
        ['label' => 'Emergency Request'],
    ],
])

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="sc-card p-4 mb-3">
                    <h3 class="h5 text-medical">When to use this form</h3>
                    <ul class="mb-0 ps-3 text-muted">
                        <li class="mb-2">Referring clinic or ambulance coordinating a transfer</li>
                        <li class="mb-2">Family bringing a critically ill patient from home</li>
                        <li>Need for ICU / ventilator / specialty standby</li>
                    </ul>
                </div>
                <div class="alert alert-danger">
                    <strong>Life-threatening emergency?</strong><br>
                    Call <a href="tel:+9242111911911" class="alert-link">+92 42 111 911 911</a> immediately. Do not wait for form confirmation.
                </div>
                <a href="{{ url('/emergency/availability') }}" class="btn btn-outline-medical w-100">Check Live Availability</a>
            </div>
            <div class="col-lg-8">
                <div class="sc-card p-4 p-md-5">
                    <form method="POST" action="{{ url('/emergency/request') }}" data-confirm="Submit this emergency request to ShifaCore Hospital?">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="patient_name" class="form-label">Patient Name <span class="text-danger">*</span></label>
                                <input type="text" name="patient_name" id="patient_name" class="form-control" required value="{{ old('patient_name') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="tel" name="contact_number" id="contact_number" class="form-control" required
                                       placeholder="+92 3XX XXXXXXX" value="{{ old('contact_number') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="emergency_type" class="form-label">Emergency Type <span class="text-danger">*</span></label>
                                <select name="emergency_type" id="emergency_type" class="form-select" required>
                                    <option value="">Select type</option>
                                    @foreach (['Trauma / Accident', 'Cardiac', 'Respiratory Distress', 'Stroke / Neurological', 'Obstetric', 'Pediatric', 'Poisoning', 'Other Medical'] as $type)
                                        <option value="{{ $type }}" @selected(old('emergency_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="department_id" class="form-label">Preferred Specialty</label>
                                <select name="department_id" id="department_id" class="form-select">
                                    <option value="">No preference / Triage will decide</option>
                                    @foreach (($departments ?? []) as $department)
                                        <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="required_facility" class="form-label">Required Facility</label>
                                <select name="required_facility" id="required_facility" class="form-select">
                                    <option value="">Not sure</option>
                                    @foreach (['Emergency Bay', 'ICU Bed', 'Ventilator', 'OT Standby', 'Maternity Labour Room', 'Isolation'] as $fac)
                                        <option value="{{ $fac }}" @selected(old('required_facility') === $fac)>{{ $fac }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="estimated_arrival" class="form-label">Estimated Arrival</label>
                                <input type="datetime-local" name="estimated_arrival" id="estimated_arrival" class="form-control"
                                       value="{{ old('estimated_arrival') }}">
                            </div>
                            <div class="col-12">
                                <label for="patient_condition" class="form-label">Patient Condition <span class="text-danger">*</span></label>
                                <textarea name="patient_condition" id="patient_condition" class="form-control" rows="4" required
                                          placeholder="Describe consciousness, vitals if known, injuries, allergies, and current treatments">{{ old('patient_condition') }}</textarea>
                            </div>
                        </div>
                        <div class="form-check mt-3 mb-4">
                            <input class="form-check-input" type="checkbox" id="confirm_accuracy" required>
                            <label class="form-check-label" for="confirm_accuracy">
                                I confirm the information is accurate to the best of my knowledge and understand this does not replace emergency calling.
                            </label>
                        </div>
                        <button type="submit" class="btn btn-medical btn-lg">
                            <i class="fa-solid fa-paper-plane me-1"></i> Submit Emergency Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
