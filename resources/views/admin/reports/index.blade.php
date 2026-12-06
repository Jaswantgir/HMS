@extends('layouts.admin')
@section('title', 'Reports')
@section('content')
<form method="GET" class="row g-2 mb-3">
<div class="col-auto"><input type="date" name="from" value="{{ $from }}" class="form-control"></div>
<div class="col-auto"><input type="date" name="to" value="{{ $to }}" class="form-control"></div>
<div class="col-auto"><button class="btn btn-primary">Apply</button></div>
</form>
<div class="row g-3">
<div class="col-lg-7"><div class="stat-card"><h5>Appointments by Day</h5>
<table class="table table-sm mb-0"><thead><tr><th>Day</th><th>Total</th></tr></thead><tbody>
@forelse($appointmentsByDay as $row)
<tr><td>{{ $row->day }}</td><td>{{ $row->total }}</td></tr>
@empty
<tr><td colspan="2" class="text-muted">No data.</td></tr>
@endforelse
</tbody></table></div></div>
<div class="col-lg-5"><div class="stat-card"><h5>Bed Occupancy</h5>
<ul class="mb-0">
<li>Total: {{ $bedOccupancy['total'] }}</li>
<li>Available: {{ $bedOccupancy['available'] }}</li>
<li>Occupied: {{ $bedOccupancy['occupied'] }}</li>
<li>Reserved: {{ $bedOccupancy['reserved'] }}</li>
<li>Maintenance: {{ $bedOccupancy['maintenance'] }}</li>
<li><strong>Occupancy rate: {{ $bedOccupancy['rate'] }}%</strong></li>
</ul></div></div>
</div>
@endsection