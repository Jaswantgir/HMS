@extends('layouts.patient')
@section('title', 'Medical Records')
@section('content')
<div class="portal-card mb-4">
  <div class="d-flex justify-content-between flex-wrap gap-3 align-items-center">
    <div>
      <h5 class="mb-1">{{ $patient->full_name }}</h5>
      <div class="text-muted">MR {{ $patient->mr_number }} · Lifetime medical record</div>
      <div class="small mt-1">Allergies: {{ $patient->allergies ?: 'None recorded' }}</div>
    </div>
    @if(!empty($qrDataUrl))
      <div class="text-center">
        <img src="{{ $qrDataUrl }}" alt="Patient QR" style="max-width:140px">
        <div class="small text-muted">Your Patient QR</div>
      </div>
    @endif
  </div>
</div>

<div class="portal-card mb-4">
<h5>Consultations</h5>
@forelse($consultations as $c)
<div class="border-bottom py-2">
  <strong>{{ $c->created_at?->format('d M Y') }}</strong> · {{ $c->doctor?->user?->name }}
  <div class="small">Diagnosis: {{ $c->diagnosis ?: '—' }}</div>
  <div class="small text-muted">{{ $c->treatment_plan }}</div>
</div>
@empty
<p class="text-muted">No completed consultations.</p>
@endforelse
</div>

<div class="portal-card mb-4">
<h5>Reports</h5>
@forelse($reports as $r)
<div class="border-bottom py-2"><strong>{{ $r->title }}</strong>
<div class="small text-muted">{{ $r->report_date?->format('d M Y') }} · {{ $r->report_type }}</div>
@if($r->summary)<div class="small">{{ $r->summary }}</div>@endif
</div>
@empty
<p class="text-muted">No reports available.</p>
@endforelse
</div>

<div class="portal-card mb-4">
<h5>Prescriptions</h5>
@forelse($prescriptions as $p)
<div class="border-bottom py-2">Prescription #{{ $p->id }} · {{ $p->doctor?->user?->name }}
<ul class="small mb-0">@foreach($p->items as $item)<li>{{ $item->medicine_name ?? $item->drug_name ?? 'Medicine' }}</li>@endforeach</ul>
</div>
@empty
<p class="text-muted">No prescriptions.</p>
@endforelse
</div>

<div class="portal-card mb-4">
<h5>Admissions</h5>
@forelse($admissions as $a)
<div class="small border-bottom py-2">{{ $a->admission_number }} — {{ $a->ward?->name }} / {{ $a->bed?->bed_number }} ({{ $a->admission_status }})</div>
@empty
<p class="text-muted">No admissions.</p>
@endforelse
</div>

<div class="portal-card mb-4">
<h5>Vitals History</h5>
@forelse($vitals as $v)
<div class="small border-bottom py-2">{{ $v->created_at?->format('d M Y H:i') }} — BP {{ $v->blood_pressure ?: '—' }}, Temp {{ $v->temperature ?: '—' }}, Pulse {{ $v->heart_rate ?: '—' }}</div>
@empty
<p class="text-muted">No vitals recorded.</p>
@endforelse
</div>

<div class="portal-card">
<h5>Visit History</h5>
@forelse($history as $a)
<div class="small border-bottom py-2">{{ $a->appointment_date?->format('d M Y') }} — {{ $a->doctor?->user?->name }} ({{ $a->status }})</div>
@empty
<p class="text-muted">No visits.</p>
@endforelse
</div>
@endsection
