@extends('layouts.public')

@section('title', 'Services & Facilities')
@section('meta_description', 'Hospital services at ShifaCore — emergency, laboratory, pharmacy, ICU, beds, and more.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Services & Facilities',
    'subtitle' => 'Browse clinical and support services in a compact directory.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Services'],
    ],
])

<section class="section section-compact">
    <div class="container">
        <div class="row g-3 services-grid">
            @forelse (($services ?? []) as $service)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    @include('partials.public.service-card', ['service' => $service])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Services will appear here once published by the hospital.</div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-4">
            <a href="{{ url('/appointments/book') }}" class="btn btn-medical me-2">Book Appointment</a>
            <a href="{{ url('/emergency/availability') }}" class="btn btn-outline-medical">Emergency Availability</a>
        </div>
    </div>
</section>
@endsection
