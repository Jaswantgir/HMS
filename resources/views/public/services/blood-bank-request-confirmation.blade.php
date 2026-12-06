@extends('layouts.public')

@section('title', 'Blood Request Confirmation')
@section('meta_description', 'Your ShifaCore blood request details and status.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Blood Request',
    'subtitle' => 'Keep your request ID for blood bank follow-up.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Services', 'url' => url('/services')],
        ['label' => 'Blood Bank', 'url' => url('/services/blood-bank')],
        ['label' => 'Confirmation'],
    ],
])

<section class="section section-compact">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="confirmation-box">
                    <div class="success-icon"><i class="fa-solid fa-check"></i></div>
                    <h2 class="h3 mb-2">Request Submitted</h2>
                    <p class="text-muted mb-4">Your blood request has been saved. The blood bank team will review and update the status shortly.</p>

                    <div class="bg-sc-light rounded-3 p-3 mb-4 text-start">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="small text-muted">Blood Request ID</div>
                                <div class="fs-5 fw-bold text-medical">{{ $request->request_number }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Status</div>
                                <div><span class="badge badge-bb-req-{{ $request->status }} text-capitalize">{{ $request->status }}</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Patient</div>
                                <div class="fw-semibold">{{ $request->patient_name }} · {{ $request->patient_age }} · {{ $request->gender }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Blood group / units</div>
                                <div class="fw-semibold">{{ $request->blood_group }} · {{ $request->units_required }} unit(s)</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Required date</div>
                                <div class="fw-semibold">{{ $request->required_date?->format('D, d M Y') }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Urgency</div>
                                <div class="fw-semibold text-capitalize">{{ $request->urgency }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Ward</div>
                                <div class="fw-semibold">{{ $request->hospital_ward }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Doctor</div>
                                <div class="fw-semibold">{{ $request->doctor_name }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="{{ url('/services/blood-bank') }}" class="btn btn-medical">Back to Blood Bank</a>
                        <a href="{{ url('/') }}" class="btn btn-outline-medical">Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
