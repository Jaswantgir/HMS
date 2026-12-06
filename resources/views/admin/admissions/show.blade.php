@extends('layouts.admin')
@section('title', 'Admission '.$admission->admission_number)
@section('content')
<div class="stat-card mb-3">
  <div class="d-flex justify-content-between flex-wrap gap-2">
    <div>
      <h4 class="mb-1">{{ $admission->admission_number }}</h4>
      <div class="text-muted">{{ $admission->patient?->full_name }} · {{ $admission->patient?->mr_number }}
        @if($admission->patient?->is_guest)<span class="badge bg-warning text-dark">Guest</span>@endif
        · {{ $admission->admission_status }}
      </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      @if($admission->patient?->is_guest)
        <a href="{{ route('admin.patients.convert', $admission->patient) }}" class="btn btn-warning">Complete Registration</a>
      @endif
      <a href="{{ route('admin.visitors.create', ['admission_id' => $admission->id]) }}" class="btn btn-outline-primary">Issue Visitor Pass</a>
      <a href="{{ route('admin.patients.show', $admission->patient) }}" class="btn btn-outline-secondary">Patient</a>
    </div>
  </div>
  <hr>
  <div class="row g-2 small">
    <div class="col-md-3"><strong>Ward:</strong> {{ $admission->ward?->name }}</div>
    <div class="col-md-3"><strong>Bed:</strong> {{ $admission->bed?->bed_number }}</div>
    <div class="col-md-3"><strong>Doctor:</strong> {{ $admission->doctor?->user?->name }}</div>
    <div class="col-md-3"><strong>Admitted:</strong> {{ $admission->admission_date?->format('d M Y H:i') }}</div>
    <div class="col-12"><strong>Reason:</strong> {{ $admission->admission_reason }}</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="stat-card">
      <h5>Primary Attendant</h5>
      @if($primary)
        <p class="mb-1"><strong>{{ $primary->name }}</strong> ({{ $primary->relationship ?: 'Relative' }})</p>
        <p class="small text-muted mb-2">{{ $primary->phone }} · {{ $primary->pass_number }}</p>
        @if($attendantQr)<img src="{{ $attendantQr }}" alt="Attendant QR" style="max-width:140px">@endif
      @else
        <form method="POST" action="{{ route('admin.admissions.attendants.store', $admission) }}">@csrf
          <div class="row g-2">
            <div class="col-md-6"><input name="name" class="form-control" placeholder="Name" required></div>
            <div class="col-md-6"><input name="phone" class="form-control" placeholder="Mobile"></div>
            <div class="col-md-6"><input name="relationship" class="form-control" placeholder="Relationship"></div>
            <div class="col-md-6"><input name="cnic" class="form-control" placeholder="CNIC"></div>
          </div>
          <button class="btn btn-sm btn-primary mt-2">Register Primary Attendant</button>
        </form>
      @endif
    </div>
  </div>
  <div class="col-lg-6">
    <div class="stat-card">
      <h5>Visitor Passes</h5>
      <ul class="mb-2">
        @forelse($admission->visitorPasses as $pass)
          <li><a href="{{ route('admin.visitors.pass', $pass) }}">{{ $pass->pass_number }}</a> — {{ $pass->visitor_name }} ({{ $pass->pass_type }} / {{ $pass->status }})</li>
        @empty
          <li class="text-muted">No visitor passes yet.</li>
        @endforelse
      </ul>
      @if($admission->isActive())
      <form method="POST" action="{{ route('admin.admissions.discharge', $admission) }}" onsubmit="return confirm('Discharge this patient?')">@csrf
        <textarea name="discharge_summary" class="form-control mb-2" rows="2" placeholder="Discharge summary"></textarea>
        <button class="btn btn-outline-danger btn-sm">Discharge</button>
      </form>
      @endif
    </div>
  </div>
</div>
@endsection
