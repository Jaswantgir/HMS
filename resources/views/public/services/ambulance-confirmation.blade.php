@extends('layouts.public')

@section('title', 'Ambulance Booking Confirmed')
@section('meta_description', 'Your ShifaCore ambulance booking details and status.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Ambulance Booking',
    'subtitle' => 'Keep your booking ID handy for dispatch coordination.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Services', 'url' => url('/services')],
        ['label' => 'Ambulance', 'url' => url('/services/ambulance')],
        ['label' => 'Confirmation'],
    ],
])

<section class="section section-compact">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="confirmation-box amb-confirm">
                    <div class="success-icon"><i class="fa-solid fa-check"></i></div>
                    <h2 class="h3 mb-2">Booking Received</h2>
                    <p class="text-muted mb-4">Your ambulance request has been saved. Our dispatch desk will confirm and share an ETA shortly.</p>

                    <div class="bg-sc-light rounded-3 p-3 mb-4 text-start">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="small text-muted">Booking ID</div>
                                <div class="fs-5 fw-bold text-medical">{{ $booking->booking_number }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Status</div>
                                <div>
                                    <span class="badge badge-booking-{{ $booking->status }} text-capitalize">{{ $booking->status }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Patient</div>
                                <div class="fw-semibold">{{ $booking->patient_name }} · {{ $booking->patient_age }} yrs · {{ $booking->gender }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Requested for</div>
                                <div class="fw-semibold">{{ $booking->booking_at?->format('D, d M Y · h:i A') }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Ambulance</div>
                                <div class="fw-semibold">
                                    @if ($booking->ambulance)
                                        {{ $booking->ambulance->name }} ({{ $booking->ambulance->code }})
                                    @else
                                        Best available · {{ $booking->required_ambulance_type }}
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Emergency type</div>
                                <div class="fw-semibold">{{ $booking->emergency_type }}</div>
                            </div>
                            <div class="col-12">
                                <div class="small text-muted">Pickup</div>
                                <div class="fw-semibold">{{ $booking->pickup_address }}</div>
                            </div>
                            <div class="col-12">
                                <div class="small text-muted">Destination</div>
                                <div class="fw-semibold">{{ $booking->destination_address }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Contact</div>
                                <div class="fw-semibold">{{ $booking->contact_number }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Booked by</div>
                                <div class="fw-semibold">{{ $booking->booker_name }} ({{ $booking->booker_relationship }})</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="{{ url('/services/ambulance') }}" class="btn btn-medical">Back to Ambulance Service</a>
                        <a href="{{ url('/') }}" class="btn btn-outline-medical">Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
