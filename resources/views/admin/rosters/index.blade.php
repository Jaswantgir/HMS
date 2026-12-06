@extends('layouts.admin')
@section('title', 'Duty Roster')
@section('content')
<div class="row g-3">
<div class="col-lg-6">
<div class="stat-card mb-3">
<h5>Add Schedule</h5>
<form method="POST" action="{{ route('admin.rosters.schedules.store') }}">@csrf
<div class="row g-2">
<div class="col-12"><select name="doctor_id" class="form-select" required><option value="">Doctor</option>@foreach($doctors as $d)<option value="{{ $d->id }}">{{ $d->user?->name }}</option>@endforeach</select></div>
<div class="col-4"><select name="day_of_week" class="form-select" required>@foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)<option>{{ $day }}</option>@endforeach</select></div>
<div class="col-3"><input type="time" name="start_time" class="form-control" value="09:00" required></div>
<div class="col-3"><input type="time" name="end_time" class="form-control" value="13:00" required></div>
<div class="col-2"><input type="number" name="slot_duration_mins" class="form-control" value="15"></div>
</div>
<button class="btn btn-primary btn-sm mt-2">Add</button>
</form>
</div>
<div class="stat-card">
<h5>Schedules</h5>
<table class="table table-sm"><thead><tr><th>Doctor</th><th>Day</th><th>Time</th><th></th></tr></thead><tbody>
@foreach($schedules as $s)
<tr><td>{{ $s->doctor?->user?->name }}</td><td>{{ $s->day_of_week }}</td><td>{{ substr((string)$s->start_time,0,5) }}-{{ substr((string)$s->end_time,0,5) }}</td>
<td><form method="POST" action="{{ route('admin.rosters.schedules.destroy', $s) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">×</button></form></td></tr>
@endforeach
</tbody></table>
</div>
</div>
<div class="col-lg-6">
<div class="stat-card mb-3">
<h5>Add Leave</h5>
<form method="POST" action="{{ route('admin.rosters.leaves.store') }}">@csrf
<div class="row g-2">
<div class="col-12"><select name="doctor_id" class="form-select" required><option value="">Doctor</option>@foreach($doctors as $d)<option value="{{ $d->id }}">{{ $d->user?->name }}</option>@endforeach</select></div>
<div class="col-6"><input type="date" name="start_date" class="form-control" required></div>
<div class="col-6"><input type="date" name="end_date" class="form-control" required></div>
<div class="col-12"><input name="reason" class="form-control" placeholder="Reason"></div>
</div>
<button class="btn btn-primary btn-sm mt-2">Add Leave</button>
</form>
</div>
<div class="stat-card">
<h5>Leaves</h5>
<table class="table table-sm"><thead><tr><th>Doctor</th><th>Dates</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($leaves as $l)
<tr><td>{{ $l->doctor?->user?->name }}</td><td>{{ $l->start_date?->format('d M') }} - {{ $l->end_date?->format('d M Y') }}</td><td>{{ $l->status }}</td>
<td><form method="POST" action="{{ route('admin.rosters.leaves.destroy', $l) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">×</button></form></td></tr>
@endforeach
</tbody></table>{{ $leaves->links() }}
</div>
</div>
</div>
@endsection