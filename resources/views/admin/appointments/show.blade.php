@extends('layouts.admin')
@section('title', 'Appointment')
@section('content')
<div class="stat-card mb-3">
  <h4>{{ $appointment->appointment_number }}</h4>
  <p class="mb-1">{{ $appointment->patient?->full_name }} with {{ $appointment->doctor?->user?->name }}</p>
  <p class="text-muted">{{ $appointment->appointment_date?->format('D, d M Y') }} at {{ substr((string)$appointment->appointment_time,0,5) }} · {{ $appointment->department?->name }}</p>
  <p><strong>Status:</strong> {{ $appointment->status }}</p>
  <p><strong>Reason:</strong> {{ $appointment->reason ?: '—' }}</p>
  <p class="small text-muted">QR: {{ $appointment->qr_token }}</p>
</div>
<div class="stat-card">
  <form method="POST" action="{{ route('admin.appointments.status', $appointment) }}" class="row g-2 align-items-end">@csrf @method('PATCH')
    <div class="col-md-6"><label class="form-label">Update Status</label>
      <select name="status" class="form-select">@foreach(['Scheduled','Confirmed','Checked In','In Consultation','Completed','Cancelled','No Show'] as $s)<option value="{{ $s }}" @selected($appointment->status===$s)>{{ $s }}</option>@endforeach</select>
    </div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Save</button></div>
  </form>
  @if($appointment->status !== 'Cancelled')
  <form method="POST" action="{{ route('admin.appointments.cancel', $appointment) }}" class="mt-3" onsubmit="return confirm('Cancel this appointment?')">@csrf @method('PATCH')
    <button class="btn btn-outline-danger">Cancel Appointment</button>
  </form>
  @endif
</div>
@endsection