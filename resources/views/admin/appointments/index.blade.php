@extends('layouts.admin')
@section('title', 'Appointments')
@section('content')
<form class="row g-2 mb-3" method="GET">
  <div class="col-md-2"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
  <div class="col-md-2"><select name="status" class="form-select"><option value="">All statuses</option>@foreach(['Scheduled','Confirmed','Checked In','In Consultation','Completed','Cancelled','No Show'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select></div>
  <div class="col-md-2"><select name="doctor_id" class="form-select"><option value="">All doctors</option>@foreach($doctors as $d)<option value="{{ $d->id }}" @selected(request('doctor_id')==$d->id)>{{ $d->user?->name }}</option>@endforeach</select></div>
  <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search #"></div>
  <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
</form>
<div class="stat-card">
<table class="table align-middle mb-0">
<thead><tr><th>#</th><th>Date</th><th>Patient</th><th>Doctor</th><th>Status</th><th></th></tr></thead>
<tbody>
@forelse($appointments as $a)
<tr>
<td>{{ $a->appointment_number }}</td>
<td>{{ $a->appointment_date?->format('d M Y') }} {{ substr((string)$a->appointment_time,0,5) }}</td>
<td>{{ $a->patient?->full_name }}</td>
<td>{{ $a->doctor?->user?->name }}</td>
<td><span class="badge text-bg-secondary">{{ $a->status }}</span></td>
<td><a href="{{ route('admin.appointments.show', $a) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
</tr>
@empty
<tr><td colspan="6" class="text-muted">No appointments.</td></tr>
@endforelse
</tbody></table>
{{ $appointments->links() }}
</div>
@endsection