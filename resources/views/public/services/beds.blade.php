@extends('layouts.public')

@section('title', 'Beds & Room Availability')
@section('meta_description', 'Live ward and room availability at ShifaCore Hospital.')

@php
    $details = $service->details ?? [];
    $overview = $details['overview'] ?? $service->description;
    $contact = $details['contact'] ?? [];
    $phone = $contact['phone'] ?? '+92 42 111 744 322';
    $desk = $contact['desk'] ?? 'Ground Floor — Admissions';
    $totals = $totals ?? [
        'total' => collect($wards ?? [])->sum('total'),
        'available' => collect($wards ?? [])->sum('available'),
        'occupied' => collect($wards ?? [])->sum('occupied'),
    ];
@endphp

@section('content')
@include('partials.public.page-header', [
    'title' => $service->name,
    'subtitle' => 'Live capacity from hospital bed management.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Services', 'url' => url('/services')],
        ['label' => 'Beds & Rooms'],
    ],
])

<section class="section section-compact service-detail-page beds-page">
    <div class="container">
        {{-- Intro --}}
        <div class="beds-hero mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="svc-panel-icon beds-hero__icon" aria-hidden="true">
                            <i class="fa-solid fa-bed-pulse"></i>
                        </div>
                        <div>
                            <p class="beds-hero__text mb-2">{{ \Illuminate\Support\Str::limit($overview, 220) }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="#bed-inquiry" class="btn btn-medical btn-sm">
                                    <i class="fa-solid fa-paper-plane me-1"></i>Request a Bed
                                </a>
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn btn-outline-medical btn-sm">
                                    <i class="fa-solid fa-phone me-1"></i>{{ $phone }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="beds-hero__meta">
                        <div class="beds-hero__meta-row">
                            <i class="fa-solid fa-building"></i>
                            <div>
                                <span class="beds-hero__meta-label">Admissions desk</span>
                                <strong>{{ $desk }}</strong>
                            </div>
                        </div>
                        <div class="beds-hero__meta-row">
                            <i class="fa-solid fa-clock"></i>
                            <div>
                                <span class="beds-hero__meta-label">Updates</span>
                                <strong>Synced from live bed inventory</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Totals --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="beds-kpi">
                    <span class="beds-kpi__label">Total beds</span>
                    <strong class="beds-kpi__value">{{ $totals['total'] }}</strong>
                </div>
            </div>
            <div class="col-md-4">
                <div class="beds-kpi beds-kpi--free">
                    <span class="beds-kpi__label">Available now</span>
                    <strong class="beds-kpi__value">{{ $totals['available'] }}</strong>
                </div>
            </div>
            <div class="col-md-4">
                <div class="beds-kpi beds-kpi--used">
                    <span class="beds-kpi__label">Occupied</span>
                    <strong class="beds-kpi__value">{{ $totals['occupied'] }}</strong>
                </div>
            </div>
        </div>

        {{-- Ward cards --}}
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
            <div>
                <h2 class="svc-panel-title mb-1">Ward Availability</h2>
                <p class="small text-muted mb-0">Current free capacity by ward</p>
            </div>
            <span class="beds-live-pill">
                <span class="beds-live-pill__dot"></span>
                Live data
            </span>
        </div>

        <div class="row g-3 mb-4">
            @forelse (($wards ?? []) as $row)
                @php
                    $ward = $row['ward'];
                    $pct = $row['total'] > 0 ? round(($row['available'] / $row['total']) * 100) : 0;
                    $usedPct = $row['total'] > 0 ? round(($row['occupied'] / $row['total']) * 100) : 0;
                @endphp
                <div class="col-sm-6 col-xl-3">
                    <article class="beds-ward-card status-{{ $row['status'] }} h-100">
                        <div class="beds-ward-card__head">
                            <div>
                                <h3 class="beds-ward-card__title">{{ $ward->name }}</h3>
                                <span class="beds-ward-card__type">{{ $ward->ward_type }}</span>
                            </div>
                            <span class="badge badge-status-{{ $row['status'] }} text-capitalize">{{ $row['status'] }}</span>
                        </div>

                        <div class="beds-ward-card__count">
                            <strong>{{ $row['available'] }}</strong>
                            <span>free of {{ $row['total'] }}</span>
                        </div>

                        <div class="beds-meter" role="img" aria-label="{{ $pct }}% available">
                            <div class="beds-meter__fill beds-meter__fill--free" style="width: {{ $pct }}%"></div>
                            <div class="beds-meter__fill beds-meter__fill--used" style="width: {{ $usedPct }}%"></div>
                        </div>

                        <div class="beds-ward-card__stats">
                            <div>
                                <strong class="text-success">{{ $row['available'] }}</strong>
                                <span>Free</span>
                            </div>
                            <div>
                                <strong class="text-danger">{{ $row['occupied'] }}</strong>
                                <span>Used</span>
                            </div>
                            <div>
                                <strong>{{ $row['total'] }}</strong>
                                <span>Total</span>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        <i class="fa-solid fa-circle-info me-2"></i>No ward or bed records are published yet.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Detail table --}}
        @if (!empty($wards) && count($wards))
            <div class="svc-panel mb-4 beds-table-panel">
                <h3 class="svc-panel-title">Detailed Breakdown</h3>
                <div class="table-responsive">
                    <table class="table align-middle beds-availability-table mb-0">
                        <thead>
                            <tr>
                                <th>Ward</th>
                                <th>Type</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Available</th>
                                <th class="text-center">Occupied</th>
                                <th class="text-center">Capacity</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($wards as $row)
                                @php
                                    $ward = $row['ward'];
                                    $pct = $row['total'] > 0 ? round(($row['available'] / $row['total']) * 100) : 0;
                                @endphp
                                <tr>
                                    <td>
                                        <strong class="beds-table-ward">{{ $ward->name }}</strong>
                                    </td>
                                    <td><span class="beds-type-chip">{{ $ward->ward_type }}</span></td>
                                    <td class="text-center">{{ $row['total'] }}</td>
                                    <td class="text-center fw-semibold text-success">{{ $row['available'] }}</td>
                                    <td class="text-center fw-semibold text-danger">{{ $row['occupied'] }}</td>
                                    <td class="text-center">
                                        <div class="beds-mini-meter" title="{{ $pct }}% free">
                                            <span style="width: {{ $pct }}%"></span>
                                        </div>
                                        <small class="text-muted">{{ $pct }}% free</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-status-{{ $row['status'] }} text-capitalize">{{ $row['status'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Inquiry --}}
        <div class="svc-panel beds-inquiry" id="bed-inquiry">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h3 class="svc-panel-title">Bed / Room Inquiry</h3>
                    <p class="small text-muted mb-3">
                        Share your preference and our admissions team will respond with the next available option.
                    </p>
                    <ul class="beds-inquiry__notes list-unstyled small mb-0">
                        <li><i class="fa-solid fa-circle-check"></i> Same-day transfer requests accepted</li>
                        <li><i class="fa-solid fa-circle-check"></i> ICU & private rooms supported</li>
                        <li><i class="fa-solid fa-circle-check"></i> Call admissions for critical cases</li>
                    </ul>
                </div>
                <div class="col-lg-8">
                    <form method="POST" action="{{ url('/services/'.$service->slug.'/request') }}" class="beds-inquiry__form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="bed_patient_name">Full name *</label>
                                <input id="bed_patient_name" type="text" name="patient_name" class="form-control" placeholder="Patient or attendant name" required value="{{ old('patient_name') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="bed_phone">Phone *</label>
                                <input id="bed_phone" type="tel" name="phone" class="form-control" placeholder="03XX XXXXXXX" required value="{{ old('phone') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="bed_ward">Preferred ward</label>
                                <select id="bed_ward" name="ward_preference" class="form-select">
                                    <option value="">Any ward</option>
                                    @foreach (($wards ?? []) as $row)
                                        <option value="{{ $row['ward']->name }}" @selected(old('ward_preference') === $row['ward']->name)>{{ $row['ward']->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="bed_email">Email (optional)</label>
                                <input id="bed_email" type="email" name="email" class="form-control" placeholder="name@email.com" value="{{ old('email') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="bed_message">Message (optional)</label>
                                <textarea id="bed_message" name="message" class="form-control" rows="3" placeholder="Clinical need, preferred date, or transfer notes">{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-medical">
                                    <i class="fa-solid fa-paper-plane me-1"></i>Submit Inquiry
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
