@extends('layouts.admin')
@section('title', 'OPD Visit')
@section('content')
<div class="stat-card mb-3">
  <div class="d-flex justify-content-between flex-wrap gap-2">
    <div>
      <h4 class="mb-1">{{ $opd->token_number }}</h4>
      <div class="text-muted">{{ $opd->patient?->full_name }} · {{ $opd->patient?->mr_number }} · {{ $opd->queue_status }}</div>
    </div>
    <div class="d-flex gap-2">
      @if($opd->patient?->is_guest)
        <a href="{{ route('admin.patients.convert', $opd->patient) }}" class="btn btn-warning">Convert Guest</a>
      @endif
      @if($opd->queue_status !== 'Completed')
        <a href="{{ route('admin.opd.consult', $opd) }}" class="btn btn-primary">Consultation</a>
      @endif
      <a href="{{ route('admin.patients.show', $opd->patient) }}" class="btn btn-outline-secondary">Patient Profile</a>
    </div>
  </div>
</div>
<div class="row g-3">
  <div class="col-md-6">
    <div class="stat-card">
      <h5>Visit Details</h5>
      <ul class="mb-0 small">
        <li>Doctor: {{ $opd->doctor?->user?->name }}</li>
        <li>Department: {{ $opd->department?->name }}</li>
        <li>Date: {{ $opd->visit_date?->format('d M Y') }}</li>
        <li>Appointment: {{ $opd->appointment?->appointment_number ?: '—' }}</li>
      </ul>
    </div>
  </div>
  <div class="col-md-6">
    <div class="stat-card">
      <h5>Latest Consultation</h5>
      @if($opd->consultation)
        <p class="mb-1"><strong>Complaint:</strong> {{ $opd->consultation->chief_complaint ?: '—' }}</p>
        <p class="mb-1"><strong>Diagnosis:</strong> {{ $opd->consultation->diagnosis ?: '—' }}</p>
        <p class="mb-0"><strong>Status:</strong> {{ $opd->consultation->status }}</p>
      @else
        <p class="text-muted mb-0">No consultation yet.</p>
      @endif
    </div>
  </div>
</div>
@endsection
