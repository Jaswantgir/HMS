@extends('layouts.admin')
@section('title', 'OPD Queue')
@section('content')
<div class="stat-card mb-3">
  <form class="row g-2 align-items-end" method="GET">
    <div class="col-md-3"><label class="form-label">Date</label><input type="date" name="date" class="form-control" value="{{ request('date', now()->toDateString()) }}"></div>
    <div class="col-md-3"><label class="form-label">Doctor</label>
      <select name="doctor_id" class="form-select">
        <option value="">All</option>
        @foreach($doctors as $d)
          <option value="{{ $d->id }}" @selected((string)$doctorId === (string)$d->id)>{{ $d->user?->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3"><label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="">All</option>
        @foreach(['Waiting','In Consultation','Completed','Transferred'] as $s)
          <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Filter</button></div>
  </form>
</div>
<div class="stat-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Token</th><th>Patient</th><th>Doctor</th><th>Status</th><th></th></tr></thead>
      <tbody>
      @forelse($visits as $v)
        <tr>
          <td>{{ $v->token_number }}</td>
          <td>{{ $v->patient?->full_name }}<div class="small text-muted">{{ $v->patient?->mr_number }}</div></td>
          <td>{{ $v->doctor?->user?->name }}</td>
          <td><span class="badge bg-secondary">{{ $v->queue_status }}</span></td>
          <td class="text-end">
            <a href="{{ route('admin.opd.show', $v) }}" class="btn btn-sm btn-outline-primary">Open</a>
            @if($v->queue_status !== 'Completed')
              <a href="{{ route('admin.opd.consult', $v) }}" class="btn btn-sm btn-primary">Consult</a>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-muted">No OPD visits for this filter.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $visits->links() }}</div>
</div>
@endsection
