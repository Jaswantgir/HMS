{{--
  Public emergency / capacity board
  Expected variables:
    $availability — Collection of HospitalAvailability
                    (resource_type, label, total, available, status, notes, last_confirmed_at)
    $lastUpdated  — Carbon|string|null overall last update (optional)
--}}
@extends('layouts.public')

@section('title', 'Emergency Availability')
@section('meta_description', 'Live emergency bed, ICU, and facility availability at ShifaCore Hospital, Lahore.')

@section('content')
@include('partials.public.page-header', [
    'title' => 'Emergency Availability',
    'subtitle' => 'Real-time capacity for emergency beds, ICU, ventilators, and related resources.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => url('/')],
        ['label' => 'Emergency Availability'],
    ],
])

<section class="emergency-strip">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <strong><i class="fa-solid fa-phone me-2"></i>Emergency Hotline:</strong>
                <a href="tel:+9242111911911">+92 42 111 911 911</a>
            </div>
            <a href="{{ url('/emergency/request') }}" class="btn btn-light btn-sm fw-bold">Submit Emergency Request</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <p class="mb-0 text-muted">
                Status badges reflect the latest confirmation from the hospital operations desk.
                @if (!empty($lastUpdated))
                    Overall last update: <strong>{{ \Illuminate\Support\Carbon::parse($lastUpdated)->diffForHumans() }}</strong>
                @endif
            </p>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.location.reload()">
                <i class="fa-solid fa-arrows-rotate me-1"></i> Refresh
            </button>
        </div>

        <div class="row g-4">
            @forelse (($availability ?? []) as $item)
                @php
                    $status = $item->status ?? 'available';
                    $pct = ($item->total ?? 0) > 0 ? round((($item->available ?? 0) / $item->total) * 100) : 0;
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="sc-card avail-card status-{{ $status }} p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="h5 mb-0">{{ $item->label }}</h3>
                            <span class="badge badge-status-{{ $status }} text-capitalize">{{ str_replace('_', ' ', $status) }}</span>
                        </div>
                        <p class="display-6 fw-bold text-medical mb-1">{{ $item->available ?? 0 }}</p>
                        <p class="text-muted mb-3">available of {{ $item->total ?? 0 }} total</p>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar
                                @if($status === 'available') bg-success
                                @elseif($status === 'limited') bg-warning
                                @else bg-danger
                                @endif"
                                 role="progressbar"
                                 style="width: {{ $pct }}%"
                                 aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        @if (!empty($item->notes))
                            <p class="small text-muted mb-2">{{ $item->notes }}</p>
                        @endif
                        <small class="text-muted">
                            <i class="fa-regular fa-clock me-1"></i>
                            Last updated
                            @if (!empty($item->last_confirmed_at))
                                {{ \Illuminate\Support\Carbon::parse($item->last_confirmed_at)->diffForHumans() }}
                            @else
                                recently
                            @endif
                        </small>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fa-solid fa-circle-info me-2"></i>
                        Availability cards will appear once operations staff publish resource status. For immediate emergencies call <a href="tel:+9242111911911" class="alert-link">+92 42 111 911 911</a>.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="alert alert-warning mt-4 mb-0">
            <strong>Important:</strong> Online availability is indicative and may change without notice. Always call the emergency line before transferring a critical patient. For planned transfers, submit an
            <a href="{{ url('/emergency/request') }}" class="alert-link">emergency request</a> so our team can prepare.
        </div>
    </div>
</section>
@endsection
