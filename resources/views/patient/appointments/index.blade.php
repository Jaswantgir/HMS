@extends('layouts.patient')
@section('title', 'My Appointments')
@section('content')
<div class="portal-card mb-4">
<h5>Upcoming</h5>
@forelse($upcoming as $a)
<div class="d-flex justify-content-between border-bottom py-2">
<div><a href="{{ route('patient.appointments.show', $a) }}">{{ $a->appointment_number }}</a>
<div class="small text-muted">{{ $a->appointment_date?->format('d M Y') }} {{ substr((string)$a->appointment_time,0,5) }} · {{ $a->doctor?->user?->name }}</div></div>
<span class="badge text-bg-primary">{{ $a->status }}</span>
</div>
@empty
<p class="text-muted">No upcoming appointments.</p>
@endforelse
{{ $upcoming->links() }}
</div>
<div class="portal-card">
<h5>History</h5>
@forelse($history as $a)
<div class="d-flex justify-content-between border-bottom py-2">
<div><a href="{{ route('patient.appointments.show', $a) }}">{{ $a->appointment_number }}</a>
<div class="small text-muted">{{ $a->appointment_date?->format('d M Y') }} · {{ $a->status }}</div></div>
</div>
@empty
<p class="text-muted">No history.</p>
@endforelse
{{ $history->links() }}
</div>
@endsection