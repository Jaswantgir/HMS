@extends('layouts.public')

@section('title', $service->name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($service->description ?? $service->name), 150))

@php
    $details = $service->details ?? [];
    $overview = $details['overview'] ?? $service->description;
    $timings = $details['timings'] ?? 'Contact service desk for hours';
    $facilities = array_slice($details['facilities'] ?? [], 0, 8);
    $charges = array_slice($details['charges'] ?? [], 0, 6);
    $contact = $details['contact'] ?? [];
    $cta = $details['cta'] ?? null;
    $phone = $contact['phone'] ?? '+92 42 111 744 322';
    $email = $contact['email'] ?? 'info@shifacore.pk';
    $desk = $contact['desk'] ?? 'ShifaCore Hospital, Lahore';
@endphp

@section('content')
@include('partials.public.page-header', [
    'title' => $service->name,
    'subtitle' => \Illuminate\Support\Str::limit($service->description, 120),
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Services', 'url' => url('/services')],
        ['label' => $service->name],
    ],
])

<section class="section section-compact service-detail-page svc-detail">
    <div class="container">
        {{-- Hero overview --}}
        <div class="svc-detail-hero mb-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="svc-panel-icon svc-detail-hero__icon" aria-hidden="true">
                            <i class="fa-solid {{ $service->icon ?? 'fa-hospital' }}"></i>
                        </div>
                        <div>
                            <span class="svc-detail-hero__eyebrow">Hospital Service</span>
                            <h2 class="svc-detail-hero__title">{{ $service->name }}</h2>
                            <p class="svc-detail-hero__text mb-3">{{ $overview }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="#service-inquiry" class="btn btn-medical btn-sm">
                                    <i class="fa-solid fa-paper-plane me-1"></i>Send Inquiry
                                </a>
                                @if (!empty($cta['url']))
                                    <a href="{{ url($cta['url']) }}" class="btn btn-outline-medical btn-sm">
                                        {{ $cta['label'] ?? 'Continue' }}
                                    </a>
                                @endif
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa-solid fa-phone me-1"></i>{{ $phone }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="svc-detail-side">
                        <div class="svc-detail-side__row">
                            <i class="fa-solid fa-clock"></i>
                            <div>
                                <span class="svc-detail-side__label">Timings</span>
                                <strong>{{ $timings }}</strong>
                            </div>
                        </div>
                        <div class="svc-detail-side__row">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <span class="svc-detail-side__label">Desk</span>
                                <strong>{{ $desk }}</strong>
                            </div>
                        </div>
                        <div class="svc-detail-side__row">
                            <i class="fa-solid fa-envelope"></i>
                            <div>
                                <span class="svc-detail-side__label">Email</span>
                                <strong><a href="mailto:{{ $email }}">{{ $email }}</a></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Info cards --}}
        <div class="row g-3 mb-4">
            @if (count($facilities))
                <div class="col-lg-{{ count($charges) ? '7' : '12' }}">
                    <div class="svc-detail-card h-100">
                        <div class="svc-detail-card__head">
                            <div class="svc-detail-card__icon"><i class="fa-solid fa-building-circle-check"></i></div>
                            <h3 class="svc-detail-card__title">Facilities</h3>
                        </div>
                        <ul class="svc-detail-list">
                            @foreach ($facilities as $item)
                                <li><i class="fa-solid fa-check"></i><span>{{ $item }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (count($charges))
                <div class="col-lg-5">
                    <div class="svc-detail-card h-100">
                        <div class="svc-detail-card__head">
                            <div class="svc-detail-card__icon svc-detail-card__icon--alt"><i class="fa-solid fa-receipt"></i></div>
                            <h3 class="svc-detail-card__title">Charges</h3>
                        </div>
                        <ul class="svc-detail-list">
                            @foreach ($charges as $charge)
                                <li><i class="fa-solid fa-tag"></i><span>{{ $charge }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        {{-- Contact strip --}}
        <div class="svc-detail-contact mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="svc-detail-contact__item">
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <span>Call</span>
                            <strong><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="svc-detail-contact__item">
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <span>Email</span>
                            <strong><a href="mailto:{{ $email }}">{{ $email }}</a></strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="svc-detail-contact__item">
                        <i class="fa-solid fa-map-pin"></i>
                        <div>
                            <span>Location</span>
                            <strong>{{ $desk }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Inquiry --}}
        <div class="svc-detail-card svc-detail-inquiry" id="service-inquiry">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="svc-detail-card__head mb-2">
                        <div class="svc-detail-card__icon"><i class="fa-solid fa-comments"></i></div>
                        <h3 class="svc-detail-card__title mb-0">Quick Inquiry</h3>
                    </div>
                    <p class="svc-detail-inquiry__text mb-3">
                        Ask about timings, medicines, or service availability. Our desk team will respond during working hours.
                    </p>
                    <a href="{{ url('/services') }}" class="btn btn-outline-medical btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i>Back to Services
                    </a>
                </div>
                <div class="col-lg-8">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ url('/services/'.$service->slug.'/request') }}" class="svc-detail-form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="svc_name">Full name *</label>
                                <input id="svc_name" type="text" name="patient_name" class="form-control" placeholder="Your full name" required value="{{ old('patient_name') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="svc_phone">Phone *</label>
                                <input id="svc_phone" type="tel" name="phone" class="form-control" placeholder="03XX XXXXXXX" required value="{{ old('phone') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="svc_email">Email</label>
                                <input id="svc_email" type="email" name="email" class="form-control" placeholder="name@email.com" value="{{ old('email') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="svc_date">Preferred date</label>
                                <input id="svc_date" type="date" name="preferred_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('preferred_date') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="svc_message">Message</label>
                                <textarea id="svc_message" name="message" class="form-control" rows="3" placeholder="How can we help?">{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-medical">
                                    <i class="fa-solid fa-paper-plane me-1"></i>Submit Inquiry
                                </button>
                                @if (!empty($cta['url']))
                                    <a href="{{ url($cta['url']) }}" class="btn btn-outline-medical">{{ $cta['label'] ?? 'Continue' }}</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
