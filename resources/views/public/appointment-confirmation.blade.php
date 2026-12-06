{{--
  Appointment confirmation
  Expected variables:
    $appointment — Appointment with patient, doctor.user, department
                   Fields: appointment_number, appointment_date, appointment_time, status,
                           qr_token, is_guest_booking, guest_access_token, reason
    $qrImageUrl  — string URL for QR code image
    $downloadUrl — string URL to download/print confirmation (optional)
--}}
@extends('layouts.public')

@section('title', 'Appointment Confirmed')
@section('meta_description', 'Your ShifaCore Hospital appointment has been confirmed. Keep your appointment number and QR code for check-in.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Appointment Confirmed',
    'subtitle' => 'Please save your appointment details for reception check-in.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Book Appointment', 'url' => url('/appointments/book')],
        ['label' => 'Confirmation'],
    ],
])

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="confirmation-box">
                    <div class="success-icon"><i class="fa-solid fa-check"></i></div>
                    <h2 class="h3 mb-2">Booking Successful</h2>
                    <p class="text-muted mb-4">Your OPD appointment at ShifaCore Hospital has been reserved. Present the QR code or appointment number at reception.</p>

                    <div class="bg-sc-light rounded-3 p-3 mb-4 text-start">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="small text-muted">Appointment Number</div>
                                <div class="fs-5 fw-bold text-medical">{{ $appointment->appointment_number ?? '—' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Status</div>
                                <div class="fw-semibold">{{ $appointment->status ?? 'Scheduled' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Date</div>
                                <div class="fw-semibold">
                                    {{ isset($appointment->appointment_date) ? \Illuminate\Support\Carbon::parse($appointment->appointment_date)->format('D, d M Y') : '—' }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Time</div>
                                <div class="fw-semibold">
                                    {{ isset($appointment->appointment_time) ? \Illuminate\Support\Carbon::parse($appointment->appointment_time)->format('h:i A') : '—' }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Doctor</div>
                                <div class="fw-semibold">{{ $appointment->doctor->user->name ?? 'Consultant' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Department</div>
                                <div class="fw-semibold">{{ $appointment->department->name ?? '—' }}</div>
                            </div>
                            @if (!empty($appointment->patient))
                                <div class="col-12">
                                    <div class="small text-muted">Patient</div>
                                    <div class="fw-semibold">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }} · {{ $appointment->patient->phone }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if (!empty($qrImageUrl))
                        <div class="mb-3">
                            <div class="small text-muted mb-2">Check-in QR Code</div>
                            <div class="qr-frame">
                                <img src="{{ $qrImageUrl }}" alt="Appointment QR Code" width="180" height="180">
                            </div>
                        </div>
                    @elseif (!empty($appointment->qr_token))
                        <div class="mb-3">
                            <div class="small text-muted mb-2">Check-in Token</div>
                            <code class="fs-6">{{ $appointment->qr_token }}</code>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                        @if (!empty($downloadUrl))
                            <a href="{{ $downloadUrl }}" class="btn btn-medical"><i class="fa-solid fa-download me-1"></i> Download Confirmation</a>
                        @endif
                        <button type="button" class="btn btn-outline-medical" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button>
                        <a href="{{ url('/') }}" class="btn btn-outline-secondary">Back to Home</a>
                    </div>

                    @if (!empty($appointment->is_guest_booking) && !empty($appointment->guest_access_token))
                        <div class="alert alert-warning text-start mb-0">
                            <h6 class="alert-heading"><i class="fa-solid fa-key me-1"></i> Guest Access Token</h6>
                            <p class="mb-2">You booked as a guest. Save this token to retrieve your appointment later without an account:</p>
                            <p class="mb-2"><code class="user-select-all">{{ $appointment->guest_access_token }}</code></p>
                            <p class="small mb-0">Use it on the <a href="{{ url('/appointments/lookup') }}">Find Booking</a> page together with your appointment number or mobile number. Do not share this token publicly.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
