@extends('layouts.patient')
@section('title', 'Dashboard')
@section('content')
<h2 class="h4 mb-1">Welcome, {{ $patient->first_name }}</h2>
<p class="text-muted mb-4">MR {{ $patient->mr_number }}</p>
<div class="row g-3 mb-4">
<div class="col-md-6"><div class="portal-card"><h5>Upcoming</h5>
@forelse($upcoming as $a)
<div class="mb-2"><a href="{{ route('patient.appointments.show', $a) }}">{{ $a->appointment_number }}</a>
<div class="small text-muted">{{ $a->appointment_date?->format('d M Y') }} · {{ $a->doctor?->user?->name }}</div></div>
@empty
<p class="text-muted mb-0">No upcoming appointments. <a href="{{ url('/appointments/book') }}">Book now</a></p>
@endforelse
</div></div>
<div class="col-md-6"><div class="portal-card"><h5>Recent</h5>
@forelse($recent as $a)
<div class="mb-2">{{ $a->appointment_number }} <span class="badge text-bg-light">{{ $a->status }}</span>
<div class="small text-muted">{{ $a->appointment_date?->format('d M Y') }}</div></div>
@empty
<p class="text-muted mb-0">No history yet.</p>
@endforelse
</div></div>
</div>
@endsection