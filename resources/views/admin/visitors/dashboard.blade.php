@extends('layouts.admin')
@section('title', 'Visitor Security Dashboard')
@section('content')
<div class="row g-3 mb-3">
  <div class="col-md-3"><div class="stat-card"><div class="text-muted small">Currently Inside</div><div class="fs-3">{{ $inside->count() }}</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="text-muted small">Primary Attendants Inside</div><div class="fs-3">{{ $primaryInside->count() }}</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="text-muted small">Visitors Today</div><div class="fs-3">{{ $todayCount }}</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="text-muted small">Overstay Alerts</div><div class="fs-3 text-danger">{{ $overstays->count() }}</div></div></div>
</div>

<div class="d-flex gap-2 mb-3 flex-wrap">
  <a href="{{ route('admin.visitors.scanner') }}" class="btn btn-primary">QR Entry/Exit Scanner</a>
  <a href="{{ route('admin.visitors.create') }}" class="btn btn-outline-primary">Issue Visitor Pass</a>
  @canAccess('visitor_policies')
  <a href="{{ route('admin.visitor-policies.index') }}" class="btn btn-outline-secondary">Visitor Policies</a>
  @endcanAccess
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-6">
    <div class="stat-card">
      <h5>Ward-wise Inside Count</h5>
      <ul class="mb-0">
        @forelse($wardCounts as $ward => $count)
          <li>{{ $ward }}: {{ $count }}</li>
        @empty
          <li class="text-muted">No visitors inside.</li>
        @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="stat-card">
      <h5>Overstay Cases</h5>
      <ul class="mb-0">
        @forelse($overstays as $s)
          <li class="text-danger">{{ $s->visitorPass?->visitor_name }} — {{ $s->visitorPass?->patient?->mr_number }} since {{ $s->entered_at?->format('H:i') }}</li>
        @empty
          <li class="text-muted">No overstays.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>

<div class="stat-card mb-3">
  <h5>Filters</h5>
  <form class="row g-2" method="GET">
    <div class="col-md-2"><input name="mr_number" class="form-control" placeholder="MR Number" value="{{ request('mr_number') }}"></div>
    <div class="col-md-2"><input name="patient_name" class="form-control" placeholder="Patient Name" value="{{ request('patient_name') }}"></div>
    <div class="col-md-2"><input name="visitor_name" class="form-control" placeholder="Visitor Name" value="{{ request('visitor_name') }}"></div>
    <div class="col-md-2"><input name="admission_number" class="form-control" placeholder="Admission #" value="{{ request('admission_number') }}"></div>
    <div class="col-md-2">
      <select name="ward_id" class="form-select">
        <option value="">All Wards</option>
        @foreach($wards as $w)<option value="{{ $w->id }}" @selected(request('ward_id')==$w->id)>{{ $w->name }}</option>@endforeach
      </select>
    </div>
    <div class="col-md-1"><input type="date" name="date" class="form-control" value="{{ request('date') }}"></div>
    <div class="col-md-1"><select name="entry_status" class="form-select"><option value="">Status</option><option value="inside" @selected(request('entry_status')==='inside')>Inside</option><option value="exited" @selected(request('entry_status')==='exited')>Exited</option></select></div>
    <div class="col-12"><button class="btn btn-outline-primary">Apply</button></div>
  </form>
</div>

<div class="stat-card mb-3">
  <h5>Visit Sessions</h5>
  <div class="table-responsive">
    <table class="table table-sm mb-0">
      <thead><tr><th>Visitor</th><th>Patient</th><th>Ward</th><th>Entered</th><th>Exited</th><th>Status</th></tr></thead>
      <tbody>
      @foreach($filtered as $s)
        <tr class="{{ $s->is_overstay ? 'table-danger' : '' }}">
          <td>{{ $s->visitorPass?->visitor_name }}</td>
          <td>{{ $s->visitorPass?->patient?->full_name }}<div class="small text-muted">{{ $s->visitorPass?->patient?->mr_number }}</div></td>
          <td>{{ $s->visitorPass?->admission?->ward?->name }}</td>
          <td>{{ $s->entered_at?->format('d M H:i') }}</td>
          <td>{{ $s->exited_at?->format('d M H:i') ?: '—' }}</td>
          <td>{{ $s->status }}@if($s->is_overstay) · overstay@endif</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-2">{{ $filtered->links() }}</div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="stat-card">
      <h5>Expired Passes</h5>
      <ul class="mb-0 small">
        @forelse($expiredPasses as $p)
          <li>{{ $p->pass_number }} — {{ $p->visitor_name }}</li>
        @empty
          <li class="text-muted">None</li>
        @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="stat-card">
      <h5>Recent Entry/Exit Logs</h5>
      <ul class="mb-0 small">
        @forelse($recentLogs as $log)
          <li>{{ $log->scanned_at?->format('d M H:i') }} — {{ $log->scan_type }} / {{ $log->result }} · {{ $log->visitorPass?->visitor_name ?: '—' }}</li>
        @empty
          <li class="text-muted">No scans yet.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection
