@extends('layouts.admin')
@section('title', 'Patient Profile')
@section('content')
<div class="stat-card mb-3">
  <div class="d-flex justify-content-between flex-wrap gap-2">
    <div>
      <h4 class="mb-1">{{ $patient->full_name }}
        @if($patient->is_guest)<span class="badge bg-warning text-dark">Guest</span>@else<span class="badge bg-success">Registered</span>@endif
      </h4>
      <div class="text-muted">{{ $patient->mr_number }}
        @if($patient->guest_reference && $patient->guest_reference !== $patient->mr_number)
          · was {{ $patient->guest_reference }}
        @endif
        · {{ $patient->phone }} · {{ $patient->gender }}
      </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      @if($patient->is_guest)
        <a href="{{ route('admin.patients.convert', $patient) }}" class="btn btn-warning">Convert to Registered</a>
      @endif
      <a href="{{ route('admin.admissions.create', ['patient_id' => $patient->id]) }}" class="btn btn-outline-danger">Admit</a>
      <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-outline-primary">Edit</a>
    </div>
  </div>
  <hr>
  <div class="row g-3">
    <div class="col-md-8">
      <div class="row g-2 small">
        <div class="col-md-4"><strong>Father/Husband:</strong> {{ $patient->father_husband_name ?: '—' }}</div>
        <div class="col-md-4"><strong>DOB:</strong> {{ $patient->date_of_birth?->format('d M Y') }}</div>
        <div class="col-md-4"><strong>CNIC:</strong> {{ $patient->cnic ?: '—' }}</div>
        <div class="col-md-4"><strong>Email:</strong> {{ $patient->email ?: '—' }}</div>
        <div class="col-md-4"><strong>City:</strong> {{ $patient->city }}</div>
        <div class="col-md-4"><strong>Blood:</strong> {{ $patient->blood_group ?: '—' }}</div>
        <div class="col-12"><strong>Address:</strong> {{ $patient->address ?: '—' }}</div>
        <div class="col-md-6"><strong>Emergency:</strong> {{ $patient->emergency_contact_name ?: '—' }} {{ $patient->emergency_contact_phone }}</div>
        <div class="col-12"><strong>Allergies:</strong> {{ $patient->allergies ?: 'None' }}</div>
        <div class="col-12"><strong>Medical History:</strong> {{ $patient->medical_history ?: '—' }}</div>
      </div>
    </div>
    <div class="col-md-4 text-center">
      @if($qrDataUrl)
        <img src="{{ $qrDataUrl }}" alt="Patient QR" class="img-fluid mb-2" style="max-width:180px">
        <div class="small text-muted">Permanent Patient QR</div>
      @else
        <div class="text-muted small">No Patient QR yet</div>
      @endif
    </div>
  </div>
</div>

@if($patient->duplicateCandidates->where('status','pending')->isNotEmpty())
<div class="stat-card mb-3 border-warning">
  <h5>Possible Duplicates</h5>
  @foreach($patient->duplicateCandidates->where('status','pending') as $dup)
    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
      <div>{{ $dup->matchedPatient?->full_name }} — {{ $dup->matchedPatient?->mr_number }} ({{ implode(', ', $dup->match_fields ?? []) }})</div>
      <form method="POST" action="{{ route('admin.patients.duplicates.resolve', $dup) }}" class="d-flex gap-1">@csrf
        <button name="action" value="link" class="btn btn-sm btn-primary">Link</button>
        <button name="action" value="dismiss" class="btn btn-sm btn-outline-secondary">Dismiss</button>
      </form>
    </div>
  @endforeach
</div>
@endif

<div class="row g-3">
  <div class="col-lg-6">
    <div class="stat-card h-100">
      <h5>Appointments</h5>
      <ul class="mb-0">
      @forelse($patient->appointments->take(10) as $a)
        <li><a href="{{ route('admin.appointments.show', $a) }}">{{ $a->appointment_number }}</a> — {{ $a->appointment_date?->format('d M Y') }} ({{ $a->status }})</li>
      @empty
        <li class="text-muted">No appointments.</li>
      @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="stat-card h-100">
      <h5>OPD Consultations</h5>
      <ul class="mb-0">
      @forelse($patient->consultations->take(10) as $c)
        <li>{{ $c->created_at?->format('d M Y') }} — Dr. {{ $c->doctor?->user?->name }} · {{ $c->diagnosis ?: 'No diagnosis' }} ({{ $c->status }})</li>
      @empty
        <li class="text-muted">No consultations.</li>
      @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="stat-card h-100">
      <h5>Admissions</h5>
      <ul class="mb-0">
      @forelse($patient->admissions->take(10) as $ad)
        <li><a href="{{ route('admin.admissions.show', $ad) }}">{{ $ad->admission_number }}</a> — {{ $ad->ward?->name }} ({{ $ad->admission_status }})</li>
      @empty
        <li class="text-muted">No admissions.</li>
      @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="stat-card h-100">
      <h5>Vitals History</h5>
      <ul class="mb-0 small">
      @forelse($patient->vitalSigns as $v)
        <li>{{ $v->created_at?->format('d M Y H:i') }} — BP {{ $v->blood_pressure ?: '—' }}, Temp {{ $v->temperature ?: '—' }}, Pulse {{ $v->heart_rate ?: '—' }}, Wt {{ $v->weight ?: '—' }}</li>
      @empty
        <li class="text-muted">No vitals recorded.</li>
      @endforelse
      </ul>
    </div>
  </div>
  <div class="col-12">
    <div class="stat-card">
      <h5>Medical Reports</h5>
      <ul class="mb-0">
      @forelse($patient->medicalReports->take(10) as $r)
        <li><a href="{{ route('admin.medical-reports.show', $r) }}">{{ $r->report_number }}</a> — {{ $r->title }} ({{ $r->report_date?->format('d M Y') }})</li>
      @empty
        <li class="text-muted">No medical reports.</li>
      @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection
