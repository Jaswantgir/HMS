@extends('layouts.public')

@section('title', 'Ambulance Service')
@section('meta_description', 'Book ShifaCore ambulances online — BLS, ALS, ICU and neonatal units with live availability.')

@php
    $details = $service->details ?? [];
    $overview = $details['overview'] ?? $service->description;
    $contact = $details['contact'] ?? [];
    $phone = $contact['phone'] ?? '+92 42 111 911 911';
    $types = \App\Models\Ambulance::types();
    $emergencyTypes = ['Medical Emergency', 'Trauma / Accident', 'Cardiac', 'Respiratory Distress', 'Maternity', 'Neonatal Transfer', 'Inter-facility Transfer', 'Other'];
@endphp

@section('content')
@include('partials.public.page-header', [
    'title' => $service->name,
    'subtitle' => '24/7 emergency and patient transport with live fleet status.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Services', 'url' => url('/services')],
        ['label' => 'Ambulance'],
    ],
])

<section class="section section-compact service-detail-page amb-page">
    <div class="container">
        <div class="amb-hero mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="svc-panel-icon amb-hero__icon" aria-hidden="true">
                            <i class="fa-solid fa-truck-medical"></i>
                        </div>
                        <div>
                            <p class="amb-hero__text mb-2">{{ $overview }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="#book-ambulance" class="btn btn-medical btn-sm">
                                    <i class="fa-solid fa-calendar-check me-1"></i>Book an Ambulance
                                </a>
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn btn-outline-medical btn-sm">
                                    <i class="fa-solid fa-phone me-1"></i>{{ $phone }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="amb-hero__meta">
                        <div class="amb-hero__meta-row">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <span class="amb-hero__meta-label">Dispatch desk</span>
                                <strong>{{ $contact['desk'] ?? 'Emergency Entrance — Ambulance Desk' }}</strong>
                            </div>
                        </div>
                        <div class="amb-hero__meta-row">
                            <i class="fa-solid fa-clock"></i>
                            <div>
                                <span class="amb-hero__meta-label">Coverage</span>
                                <strong>{{ $details['timings'] ?? 'Dispatch desk 24/7' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="amb-kpi">
                    <span class="amb-kpi__label">Total Ambulances</span>
                    <strong class="amb-kpi__value">{{ $summary['total'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="amb-kpi amb-kpi--available">
                    <span class="amb-kpi__label">Available</span>
                    <strong class="amb-kpi__value">{{ $summary['available'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="amb-kpi amb-kpi--unavailable">
                    <span class="amb-kpi__label">Unavailable</span>
                    <strong class="amb-kpi__value">{{ $summary['unavailable'] }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="amb-kpi amb-kpi--booked">
                    <span class="amb-kpi__label">Currently Booked</span>
                    <strong class="amb-kpi__value">{{ $summary['booked'] }}</strong>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
            <div>
                <h2 class="svc-panel-title mb-1">Available Ambulances</h2>
                <p class="small text-muted mb-0">Live fleet status from hospital dispatch</p>
            </div>
            <a href="#book-ambulance" class="btn btn-medical btn-sm">Book an Ambulance</a>
        </div>

        <div class="row g-3 mb-4">
            @forelse (($ambulances ?? []) as $unit)
                <div class="col-md-6 col-xl-4">
                    <article class="amb-card status-{{ $unit->status }} h-100">
                        <div class="amb-card__media">
                            <img src="{{ $unit->imageUrl() }}" alt="{{ $unit->name }}" loading="lazy">
                            <span class="amb-card__status badge-status-{{ $unit->status }} text-capitalize">{{ $unit->status }}</span>
                        </div>
                        <div class="amb-card__body">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <h3 class="amb-card__title">{{ $unit->name }}</h3>
                                <span class="amb-card__code">{{ $unit->code }}</span>
                            </div>
                            <div class="amb-card__type">{{ $unit->type }}</div>
                            @if ($unit->location)
                                <div class="amb-card__location"><i class="fa-solid fa-location-dot me-1"></i>{{ $unit->location }}</div>
                            @endif
                            @if ($unit->description)
                                <p class="amb-card__desc">{{ \Illuminate\Support\Str::limit($unit->description, 110) }}</p>
                            @endif
                            @if (!empty($unit->equipment))
                                <ul class="amb-card__equipment">
                                    @foreach (array_slice($unit->equipment, 0, 4) as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                    @if (count($unit->equipment) > 4)
                                        <li>+{{ count($unit->equipment) - 4 }} more</li>
                                    @endif
                                </ul>
                            @endif
                            <div class="amb-card__actions">
                                @if ($unit->isAvailable())
                                    <a href="#book-ambulance" class="btn btn-medical btn-sm amb-book-btn" data-ambulance-id="{{ $unit->id }}" data-ambulance-type="{{ $unit->type }}">
                                        <i class="fa-solid fa-calendar-check me-1"></i>Book Ambulance
                                    </a>
                                @elseif ($unit->status === 'booked')
                                    <button type="button" class="btn btn-outline-secondary btn-sm" disabled>Currently Booked</button>
                                @else
                                    <button type="button" class="btn btn-outline-secondary btn-sm" disabled>Unavailable</button>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Ambulance fleet data will appear once units are published by dispatch.</div>
                </div>
            @endforelse
        </div>

        <div class="svc-panel amb-booking" id="book-ambulance">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h3 class="svc-panel-title">Book an Ambulance</h3>
                    <p class="small text-muted mb-3">
                        Submit a booking request. Available units are reserved immediately to prevent double booking. Dispatch will confirm and share ETA.
                    </p>
                    <ul class="amb-booking__notes list-unstyled small mb-0">
                        <li><i class="fa-solid fa-circle-check"></i> Only available ambulances can be reserved</li>
                        <li><i class="fa-solid fa-circle-check"></i> Unique booking ID generated instantly</li>
                        <li><i class="fa-solid fa-circle-check"></i> For life-threatening emergencies call {{ $phone }}</li>
                    </ul>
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

                    <form method="POST" action="{{ route('services.ambulance.book') }}" class="amb-booking__form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="ambulance_id">Preferred ambulance</label>
                                <select id="ambulance_id" name="ambulance_id" class="form-select">
                                    <option value="">Assign best available</option>
                                    @foreach (($ambulances ?? []) as $unit)
                                        @if ($unit->isAvailable())
                                            <option value="{{ $unit->id }}"
                                                data-type="{{ $unit->type }}"
                                                @selected((string) old('ambulance_id') === (string) $unit->id)>
                                                {{ $unit->name }} ({{ $unit->code }}) — {{ $unit->type }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="required_ambulance_type">Required ambulance type *</label>
                                <select id="required_ambulance_type" name="required_ambulance_type" class="form-select" required>
                                    <option value="">Select type</option>
                                    @foreach ($types as $type)
                                        <option value="{{ $type }}" @selected(old('required_ambulance_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="patient_name">Patient full name *</label>
                                <input id="patient_name" type="text" name="patient_name" class="form-control" required value="{{ old('patient_name') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="patient_age">Age *</label>
                                <input id="patient_age" type="number" name="patient_age" class="form-control" min="0" max="120" required value="{{ old('patient_age') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="gender">Gender *</label>
                                <select id="gender" name="gender" class="form-select" required>
                                    <option value="">Select</option>
                                    @foreach (['Male', 'Female', 'Other'] as $g)
                                        <option value="{{ $g }}" @selected(old('gender') === $g)>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="contact_number">Contact number *</label>
                                <input id="contact_number" type="tel" name="contact_number" class="form-control" required value="{{ old('contact_number') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="emergency_contact">Emergency contact number *</label>
                                <input id="emergency_contact" type="tel" name="emergency_contact" class="form-control" required value="{{ old('emergency_contact') }}">
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="pickup_address">Pickup address *</label>
                                <input id="pickup_address" type="text" name="pickup_address" class="form-control" required value="{{ old('pickup_address') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="destination_address">Destination hospital / address *</label>
                                <input id="destination_address" type="text" name="destination_address" class="form-control" required value="{{ old('destination_address', 'ShifaCore Hospital, Gulberg III, Lahore') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="emergency_type">Emergency type *</label>
                                <select id="emergency_type" name="emergency_type" class="form-select" required>
                                    <option value="">Select</option>
                                    @foreach ($emergencyTypes as $etype)
                                        <option value="{{ $etype }}" @selected(old('emergency_type') === $etype)>{{ $etype }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="booking_at">Booking date & time *</label>
                                <input id="booking_at" type="datetime-local" name="booking_at" class="form-control" required value="{{ old('booking_at') }}">
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="medical_information">Additional medical information</label>
                                <textarea id="medical_information" name="medical_information" class="form-control" rows="3" placeholder="Allergies, current condition, equipment needs…">{{ old('medical_information') }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="booker_name">Person booking the ambulance *</label>
                                <input id="booker_name" type="text" name="booker_name" class="form-control" required value="{{ old('booker_name') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="booker_relationship">Relationship with patient *</label>
                                <input id="booker_relationship" type="text" name="booker_relationship" class="form-control" placeholder="Self / Spouse / Parent / Other" required value="{{ old('booker_relationship') }}">
                            </div>

                            <div class="col-12 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-medical">
                                    <i class="fa-solid fa-truck-medical me-1"></i>Confirm Ambulance Booking
                                </button>
                                <a href="{{ url('/services') }}" class="btn btn-outline-medical">Back to Services</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var select = document.getElementById('ambulance_id');
    var typeSelect = document.getElementById('required_ambulance_type');
    var bookingAt = document.getElementById('booking_at');

    if (bookingAt && !bookingAt.value) {
        var now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        bookingAt.value = now.toISOString().slice(0, 16);
        bookingAt.min = bookingAt.value;
    }

    document.querySelectorAll('.amb-book-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (select) {
                select.value = btn.getAttribute('data-ambulance-id') || '';
                select.dispatchEvent(new Event('change'));
            }
            if (typeSelect) {
                typeSelect.value = btn.getAttribute('data-ambulance-type') || typeSelect.value;
            }
        });
    });

    if (select && typeSelect) {
        select.addEventListener('change', function () {
            var opt = select.options[select.selectedIndex];
            if (opt && opt.dataset.type) {
                typeSelect.value = opt.dataset.type;
            }
        });
    }
});
</script>
@endpush
