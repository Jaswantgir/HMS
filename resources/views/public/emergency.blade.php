@extends('layouts.public')

@section('title', '24/7 Emergency Care')
@section('meta_description', 'ShifaCore Hospital Emergency Department — live ambulances, beds, blood bank and on-duty doctors with immediate assistance requests.')

@section('content')

{{-- Hero --}}
<section class="emg-hero">
    <div class="emg-hero__media" aria-hidden="true">
        <img src="{{ asset('images/emergency/hero.jpg') }}" alt="" loading="eager">
        <div class="emg-hero__overlay"></div>
    </div>
    <div class="container emg-hero__content">
        <span class="emg-hero__eyebrow"><i class="fa-solid fa-truck-medical me-2"></i>Emergency Department · Open 24/7</span>
        <h1 class="emg-hero__title">24/7 Emergency Medical Care</h1>
        <p class="emg-hero__subtitle">Immediate Medical Assistance When Every Second Matters.</p>
        <div class="d-flex flex-wrap gap-2 emg-hero__actions">
            <a href="tel:{{ preg_replace('/\s+/', '', $emergencyPhone) }}" class="btn emg-btn-call">
                <i class="fa-solid fa-phone me-2"></i>Call Emergency Now
            </a>
            <a href="#emg-assist" class="btn emg-btn-ghost">
                <i class="fa-solid fa-clipboard-list me-2"></i>Request Assistance
            </a>
            <a href="{{ url('/emergency/availability') }}" class="btn emg-btn-ghost">Live Availability Board</a>
        </div>
        <div class="emg-hero__phone">
            <i class="fa-solid fa-headset me-2"></i>
            Emergency line: <strong>{{ $emergencyPhone }}</strong>
        </div>
    </div>
</section>

@if (session('success'))
    <div class="container mt-3">
        <div class="alert alert-success mb-0">{{ session('success') }}</div>
    </div>
@endif

{{-- Live overview --}}
<section class="emg-section emg-stats">
    <div class="container">
        <div class="emg-section-head text-center mb-4">
            <span class="emg-eyebrow">Live Overview</span>
            <h2 class="emg-title">Emergency Capacity at a Glance</h2>
            <p class="emg-lead">Figures refresh from hospital operations systems — not placeholders.</p>
        </div>
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="emg-stat-card">
                    <div class="emg-stat-card__icon"><i class="fa-solid fa-bed-pulse"></i></div>
                    <span class="emg-stat-card__label">Available Emergency Beds</span>
                    <strong class="emg-stat-card__value">{{ $stats['emergency_beds'] }}</strong>
                    <small>ED + ICU free beds</small>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="emg-stat-card emg-stat-card--amber">
                    <div class="emg-stat-card__icon"><i class="fa-solid fa-ambulance"></i></div>
                    <span class="emg-stat-card__label">Available Ambulances</span>
                    <strong class="emg-stat-card__value">{{ $stats['ambulances'] }}</strong>
                    <small>Ready for dispatch</small>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="emg-stat-card emg-stat-card--navy">
                    <div class="emg-stat-card__icon"><i class="fa-solid fa-user-doctor"></i></div>
                    <span class="emg-stat-card__label">On-Duty Doctors</span>
                    <strong class="emg-stat-card__value">{{ $stats['doctors'] }}</strong>
                    <small>Scheduled for {{ $today }}</small>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="emg-stat-card emg-stat-card--blood">
                    <div class="emg-stat-card__icon"><i class="fa-solid fa-droplet"></i></div>
                    <span class="emg-stat-card__label">Available Blood Units</span>
                    <strong class="emg-stat-card__value">{{ $stats['blood_units'] }}</strong>
                    <small>Across all groups</small>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Quick service cards --}}
<section class="emg-section emg-services">
    <div class="container">
        <div class="emg-section-head text-center mb-4">
            <span class="emg-eyebrow">Rapid Response</span>
            <h2 class="emg-title">Emergency Quick Services</h2>
            <p class="emg-lead">Connected to live Ambulance, Beds, Blood Bank and Doctor modules.</p>
        </div>

        <div class="row g-4">
            {{-- Ambulance --}}
            <div class="col-lg-6">
                <article class="emg-service-card h-100">
                    <div class="emg-service-card__head">
                        <div class="emg-service-card__icon"><i class="fa-solid fa-truck-medical"></i></div>
                        <div>
                            <h3>Ambulance Service</h3>
                            <p>Live fleet status from dispatch</p>
                        </div>
                    </div>
                    <div class="emg-mini-stats">
                        <div><strong>{{ $ambulanceSummary['total'] }}</strong><span>Total</span></div>
                        <div><strong class="text-success">{{ $ambulanceSummary['available'] }}</strong><span>Available</span></div>
                        <div><strong class="text-danger">{{ $ambulanceSummary['unavailable'] }}</strong><span>Unavailable</span></div>
                    </div>
                    <ul class="emg-service-list">
                        @forelse ($ambulanceSummary['units'] as $unit)
                            <li>
                                <span>{{ $unit->name }} · {{ $unit->type }}</span>
                                <span class="badge badge-status-{{ $unit->status }} text-capitalize">{{ $unit->status }}</span>
                            </li>
                        @empty
                            <li class="text-muted">No ambulance units published yet.</li>
                        @endforelse
                    </ul>
                    <a href="{{ url('/services/ambulance#book-ambulance') }}" class="btn btn-medical w-100">
                        <i class="fa-solid fa-calendar-check me-1"></i>Book Ambulance
                    </a>
                </article>
            </div>

            {{-- Beds --}}
            <div class="col-lg-6">
                <article class="emg-service-card h-100">
                    <div class="emg-service-card__head">
                        <div class="emg-service-card__icon emg-service-card__icon--bed"><i class="fa-solid fa-bed"></i></div>
                        <div>
                            <h3>Emergency Bed Availability</h3>
                            <p>Synced from ward & bed inventory</p>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        @foreach ($bedCategories as $type => $row)
                            <div class="col-6">
                                <div class="emg-bed-chip">
                                    <span class="emg-bed-chip__type">{{ $type }}</span>
                                    <strong>{{ $row['available'] }}</strong>
                                    <small>free / {{ $row['total'] }} · {{ $row['occupied'] }} occupied</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ url('/services/beds-availability') }}" class="btn btn-medical w-100">
                        <i class="fa-solid fa-bed-pulse me-1"></i>Check Available Beds
                    </a>
                </article>
            </div>

            {{-- Blood --}}
            <div class="col-lg-6">
                <article class="emg-service-card h-100">
                    <div class="emg-service-card__head">
                        <div class="emg-service-card__icon emg-service-card__icon--blood"><i class="fa-solid fa-droplet"></i></div>
                        <div>
                            <h3>Blood Bank</h3>
                            <p>{{ $bloodSummary['available_groups'] }} groups in stock · {{ $bloodSummary['unavailable_groups'] }} out</p>
                        </div>
                    </div>
                    <div class="emg-blood-grid mb-3">
                        @foreach ($bloodSummary['stocks'] as $stock)
                            <div class="emg-blood-pill {{ $stock->units_available > 0 ? 'is-ok' : 'is-out' }}">
                                <strong>{{ $stock->blood_group }}</strong>
                                <span>{{ $stock->units_available }} u</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ url('/services/blood-bank#request-blood') }}" class="btn btn-medical flex-fill">
                            <i class="fa-solid fa-hand-holding-droplet me-1"></i>Request Blood
                        </a>
                        <a href="{{ url('/services/blood-bank#donate-blood') }}" class="btn btn-outline-medical flex-fill">
                            <i class="fa-solid fa-heart me-1"></i>Donate Blood
                        </a>
                    </div>
                </article>
            </div>

            {{-- Doctors --}}
            <div class="col-lg-6">
                <article class="emg-service-card h-100">
                    <div class="emg-service-card__head">
                        <div class="emg-service-card__icon emg-service-card__icon--doc"><i class="fa-solid fa-user-doctor"></i></div>
                        <div>
                            <h3>Emergency Doctors</h3>
                            <p>On-duty consultants for {{ $today }}</p>
                        </div>
                    </div>
                    <div class="emg-doc-list mb-3">
                        @forelse ($emergencyDoctors->take(3) as $doctor)
                            @php
                                $name = $doctor->user->name ?? 'Consultant';
                                $profile = url('/doctors/'.($doctor->slug ?? $doctor->id));
                                $phone = $doctor->user->phone ?? null;
                            @endphp
                            <div class="emg-doc-row">
                                <div class="emg-doc-row__photo">
                                    @if (!empty($doctor->photo))
                                        <img src="{{ asset('storage/'.$doctor->photo) }}" alt="{{ $name }}">
                                    @else
                                        <i class="fa-solid fa-user-doctor"></i>
                                    @endif
                                </div>
                                <div class="emg-doc-row__meta">
                                    <strong>{{ $name }}</strong>
                                    <span>{{ $doctor->specialization }}</span>
                                    <small class="{{ $doctor->is_available ? 'text-success' : 'text-muted' }}">
                                        {{ $doctor->is_available ? 'On duty / available' : 'Unavailable' }}
                                    </small>
                                </div>
                                <div class="emg-doc-row__actions">
                                    <a href="{{ $profile }}" class="btn btn-sm btn-outline-medical">Profile</a>
                                    @if ($phone)
                                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn btn-sm btn-medical">Contact</a>
                                    @else
                                        <a href="{{ url('/contact') }}" class="btn btn-sm btn-medical">Contact</a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="small text-muted mb-0">No on-duty doctors listed for today.</p>
                        @endforelse
                    </div>
                    <a href="{{ url('/find-a-doctor') }}" class="btn btn-outline-medical w-100">View All Doctors</a>
                </article>
            </div>
        </div>
    </div>
</section>

{{-- Info sections --}}
<section class="emg-section emg-info">
    <div class="container">
        <div class="emg-section-head text-center mb-4">
            <span class="emg-eyebrow">Clinical Pathways</span>
            <h2 class="emg-title">Emergency Care Services</h2>
        </div>
        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <div class="emg-info-card h-100">
                    <i class="fa-solid fa-hospital"></i>
                    <h3>Emergency Department</h3>
                    <p>24/7 triage, resuscitation bays, and rapid specialty call-out with pre-arrival coordination for incoming patients.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="emg-info-card h-100">
                    <i class="fa-solid fa-heart-pulse"></i>
                    <h3>ICU & Critical Care</h3>
                    <p>Ventilator-capable ICU beds, continuous monitoring, and intensivist pathways for critically ill arrivals.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="emg-info-card h-100">
                    <i class="fa-solid fa-bone"></i>
                    <h3>Trauma Care</h3>
                    <p>Stabilisation for accident and injury cases with imaging, orthopedics, and theatre access when required.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="emg-info-card h-100">
                    <i class="fa-solid fa-kit-medical"></i>
                    <h3>First Aid Guidance</h3>
                    <p>Keep airways clear, control bleeding with firm pressure, and call {{ $emergencyPhone }} before transferring a critical patient.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Admission + map + contacts --}}
<section class="emg-section emg-practical">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="emg-panel h-100">
                    <h3 class="emg-panel__title"><i class="fa-solid fa-list-check me-2"></i>Admission Instructions</h3>
                    <ol class="emg-steps">
                        <li>Call the emergency line and share patient condition.</li>
                        <li>Bring CNIC, previous reports, and current medicines if possible.</li>
                        <li>Use Emergency Entrance — Ground Floor triage desk.</li>
                        <li>Submit an assistance request so ED can prepare facilities.</li>
                        <li>Staff will accept the request before it is treated as confirmed.</li>
                    </ol>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="emg-panel h-100">
                    <h3 class="emg-panel__title"><i class="fa-solid fa-address-book me-2"></i>Emergency Contacts</h3>
                    <ul class="emg-contact-list">
                        <li>
                            <span>Emergency</span>
                            <a href="tel:{{ preg_replace('/\s+/', '', $emergencyPhone) }}">{{ $emergencyPhone }}</a>
                        </li>
                        <li>
                            <span>Hospital</span>
                            <a href="tel:{{ preg_replace('/\s+/', '', $hospitalPhone) }}">{{ $hospitalPhone }}</a>
                        </li>
                        <li>
                            <span>Ambulance desk</span>
                            <a href="{{ url('/services/ambulance') }}">Book / coordinate unit</a>
                        </li>
                        <li>
                            <span>Blood bank</span>
                            <a href="{{ url('/services/blood-bank') }}">Request or donate</a>
                        </li>
                        <li>
                            <span>Address</span>
                            <strong>{{ $hospitalAddress }}</strong>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="emg-panel h-100">
                    <h3 class="emg-panel__title"><i class="fa-solid fa-map-location-dot me-2"></i>Hospital Location</h3>
                    <p class="small text-muted mb-2">{{ $hospitalAddress }}</p>
                    <div class="emg-map">
                        <iframe
                            title="ShifaCore Hospital location map"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://maps.google.com/maps?q=Gulberg%20III%20Lahore&t=&z=14&ie=UTF8&iwloc=&output=embed">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Assistance form --}}
<section class="emg-section emg-assist" id="emg-assist">
    <div class="container">
        <div class="emg-assist-card">
            <div class="row g-4">
                <div class="col-lg-4">
                    <span class="emg-eyebrow">Assistance Request</span>
                    <h2 class="emg-title mb-2">Need Emergency Help?</h2>
                    <p class="emg-lead mb-3">
                        Submit a request for the ED team. Your request stays <strong>Pending</strong> until authorised hospital staff reviews and accepts it.
                    </p>
                    <div class="alert alert-danger emg-alert">
                        <strong>Life-threatening situation?</strong><br>
                        Call <a href="tel:{{ preg_replace('/\s+/', '', $emergencyPhone) }}">{{ $emergencyPhone }}</a> immediately — do not wait for online confirmation.
                    </div>
                </div>
                <div class="col-lg-8">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('emergency.request.store') }}" class="emg-form" data-confirm="Submit this emergency assistance request? It will remain pending until staff accepts it.">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="emg_patient_name">Patient name *</label>
                                <input id="emg_patient_name" type="text" name="patient_name" class="form-control" required maxlength="150" value="{{ old('patient_name') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="emg_contact">Contact number *</label>
                                <input id="emg_contact" type="tel" name="contact_number" class="form-control" required maxlength="30" value="{{ old('contact_number') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="emg_type">Emergency type *</label>
                                <select id="emg_type" name="emergency_type" class="form-select" required>
                                    <option value="">Select type</option>
                                    @foreach (['Trauma / Accident','Cardiac','Respiratory Distress','Stroke','Maternity','Pediatric Emergency','Medical Emergency','Other'] as $type)
                                        <option value="{{ $type }}" @selected(old('emergency_type')===$type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="emg_service">Required service *</label>
                                <select id="emg_service" name="required_service" class="form-select" required>
                                    <option value="">Select service</option>
                                    @foreach (['Ambulance','Emergency Bed','ICU Bed','Blood Bank','Trauma Care','Doctor Consultation','General ED Support'] as $svc)
                                        <option value="{{ $svc }}" @selected(old('required_service')===$svc)>{{ $svc }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="emg_location">Current location *</label>
                                <input id="emg_location" type="text" name="current_location" class="form-control" required maxlength="255" placeholder="Area / landmark / transferring facility" value="{{ old('current_location') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="emg_desc">Short description *</label>
                                <textarea id="emg_desc" name="patient_condition" class="form-control" rows="3" required maxlength="5000" placeholder="Briefly describe the emergency">{{ old('patient_condition') }}</textarea>
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn emg-btn-call">
                                    <i class="fa-solid fa-paper-plane me-1"></i>Submit Assistance Request
                                </button>
                                <a href="{{ url('/emergency/request') }}" class="btn emg-btn-ghost-dark">Full ED Pre-arrival Form</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
