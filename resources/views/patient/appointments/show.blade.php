@extends('layouts.patient')
@section('title', 'Appointment')
@section('content')
<div class="portal-card text-center">
<h4>{{ $appointment->appointment_number }}</h4>
<p class="mb-1">{{ $appointment->doctor?->user?->name }} · {{ $appointment->department?->name }}</p>
<p class="text-muted">{{ $appointment->appointment_date?->format('D, d M Y') }} at {{ substr((string)$appointment->appointment_time,0,5) }}</p>
<p><span class="badge text-bg-primary">{{ $appointment->status }}</span></p>
<img src="{{ $qrImageUrl }}" alt="QR" class="img-fluid my-3" style="max-width:220px">
<p class="small text-muted">Present this QR at reception for check-in.</p>
<a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-primary">Back</a>
</div>
@endsection