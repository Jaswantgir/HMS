@extends('layouts.public')

@section('title', 'Donation Registration Confirmation')
@section('meta_description', 'Your ShifaCore blood donation registration details.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Donation Registration',
    'subtitle' => 'Thank you for registering as a blood donor.',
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
                    <div class="success-icon"><i class="fa-solid fa-heart"></i></div>
                    <h2 class="h3 mb-2">Registration Received</h2>
                    <p class="text-muted mb-4">Your donor registration is saved. Stock is updated only after the blood bank verifies and completes your donation.</p>

                    <div class="bg-sc-light rounded-3 p-3 mb-4 text-start">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="small text-muted">Donation Registration ID</div>
                                <div class="fs-5 fw-bold text-medical">{{ $donation->registration_number }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Status</div>
                                <div><span class="badge badge-bb-don-{{ $donation->status }} text-capitalize">{{ $donation->status }}</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Donor</div>
                                <div class="fw-semibold">{{ $donation->donor_name }} · {{ $donation->age }} · {{ $donation->gender }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Blood group</div>
                                <div class="fw-semibold">{{ $donation->blood_group }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Preferred date</div>
                                <div class="fw-semibold">{{ $donation->preferred_donation_date?->format('D, d M Y') }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Contact</div>
                                <div class="fw-semibold">{{ $donation->contact_number }}</div>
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
