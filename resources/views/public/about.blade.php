{{--
  About page
  Expected variables (optional):
    $stats — array with keys: doctors, departments, beds, years (optional)
--}}
@extends('layouts.public')

@section('title', 'About Us')
@section('meta_description', 'Learn about ShifaCore Hospital in Gulberg III, Lahore — our mission, clinical standards, and commitment to patient-centred care.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'About ShifaCore Hospital',
    'subtitle' => 'A multi-specialty hospital serving Lahore with integrity, clinical excellence, and compassion.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'About'],
    ],
])

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="section-eyebrow">Our Story</span>
                <h2 class="section-title">Healthcare Rooted in Trust</h2>
                <p>ShifaCore Hospital was established to give families in Lahore reliable access to consultant-led care without unnecessary delays. From our campus on Shifa Avenue in Gulberg III, we combine experienced physicians, modern diagnostics, and a digital patient journey that starts with online booking and ends with clear discharge guidance.</p>
                <p>We treat acute emergencies, chronic conditions, maternity cases, and elective surgical pathways under one coordinated system. Our nursing and allied teams work alongside consultants so that every patient — whether arriving by ambulance or for a scheduled OPD visit — receives timely, respectful care.</p>
                <p class="mb-0">Today ShifaCore continues to invest in critical care capacity, electronic medical records, and community health education across Punjab.</p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="sc-card p-4 text-center">
                            <div class="display-6 fw-bold text-medical">{{ $stats['doctors'] ?? '50+' }}</div>
                            <div class="text-muted">Specialist Doctors</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="sc-card p-4 text-center">
                            <div class="display-6 fw-bold text-medical">{{ $stats['departments'] ?? '12' }}</div>
                            <div class="text-muted">Departments</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="sc-card p-4 text-center">
                            <div class="display-6 fw-bold text-medical">{{ $stats['beds'] ?? '180+' }}</div>
                            <div class="text-muted">Inpatient Beds</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="sc-card p-4 text-center">
                            <div class="display-6 fw-bold text-medical">{{ $stats['years'] ?? '15+' }}</div>
                            <div class="text-muted">Years of Service</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="sc-card h-100 p-4">
                    <div class="card-icon"><i class="fa-solid fa-bullseye"></i></div>
                    <h4 class="h5">Mission</h4>
                    <p class="text-muted mb-0">To deliver safe, evidence-based medical care that is accessible, transparent, and centred on the dignity of every patient and family.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="sc-card h-100 p-4">
                    <div class="card-icon"><i class="fa-solid fa-eye"></i></div>
                    <h4 class="h5">Vision</h4>
                    <p class="text-muted mb-0">To be Lahore’s most trusted community hospital — recognised for clinical quality, digital convenience, and compassionate service.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="sc-card h-100 p-4">
                    <div class="card-icon"><i class="fa-solid fa-handshake-angle"></i></div>
                    <h4 class="h5">Values</h4>
                    <p class="text-muted mb-0">Integrity, clinical accountability, teamwork, respect for patients’ time, and continuous improvement in safety and outcomes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <span class="section-eyebrow">Standards</span>
        <h2 class="section-title">How We Care</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div class="card-icon flex-shrink-0"><i class="fa-solid fa-user-doctor"></i></div>
                    <div>
                        <h5>Consultant-Led Clinics</h5>
                        <p class="text-muted">OPD sessions are supervised by FCPS/FRCS qualified consultants with defined consultation slots and clear follow-up plans.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div class="card-icon flex-shrink-0"><i class="fa-solid fa-shield-heart"></i></div>
                    <div>
                        <h5>Infection Prevention</h5>
                        <p class="text-muted">Hospital-wide protocols for hand hygiene, isolation, sterilisation of theatres, and visitor guidance during outbreaks.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div class="card-icon flex-shrink-0"><i class="fa-solid fa-laptop-medical"></i></div>
                    <div>
                        <h5>Digital Patient Journey</h5>
                        <p class="text-muted">Online appointment booking, QR-based check-in, electronic prescriptions, and guest booking retrieval by mobile number.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div class="card-icon flex-shrink-0"><i class="fa-solid fa-people-group"></i></div>
                    <div>
                        <h5>Community Focus</h5>
                        <p class="text-muted">Health awareness sessions, antenatal classes, and transparent publishing of emergency bed availability for referring clinicians.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="{{ url('/appointments/book') }}" class="btn btn-medical me-2">Book an Appointment</a>
            <a href="{{ url('/contact') }}" class="btn btn-outline-medical">Contact Our Team</a>
        </div>
    </div>
</section>
@endsection
