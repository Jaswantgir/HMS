@extends('layouts.admin')
@section('title', 'Ambulance')
@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Ambulance Pre-arrivals</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.ambulance-fleet.index') }}" class="btn btn-outline-primary btn-sm">Fleet</a>
        <a href="{{ route('admin.ambulance-bookings.index') }}" class="btn btn-outline-primary btn-sm">Bookings</a>
        <a href="{{ route('admin.ambulances.create') }}" class="btn btn-primary btn-sm">Log Incoming</a>
    </div>
</div>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>Ref</th><th>Patient</th><th>ETA</th><th>Status</th><th>Ready</th><th></th></tr></thead><tbody>
@foreach($ambulances as $a)
<tr>
<td>{{ $a->reference_number }}</td><td>{{ $a->patient_name ?: $a->patient_reference }}</td>
<td>{{ $a->estimated_arrival?->format('d M H:i') }}</td><td>{{ $a->status }}</td>
<td>{{ $a->readiness_confirmed ? 'Yes' : 'No' }}</td>
<td class="text-nowrap">
<form method="POST" action="{{ route('admin.ambulances.status', $a) }}" class="d-inline">@csrf @method('PATCH')
<select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">@foreach(['incoming','acknowledged','preparing','ready','arrived','completed','cancelled'] as $s)<option value="{{ $s }}" @selected($a->status===$s)>{{ $s }}</option>@endforeach</select>
</form>
@unless($a->readiness_confirmed)
<form method="POST" action="{{ route('admin.ambulances.ready', $a) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Confirm Ready</button></form>
@endunless
</td></tr>
@endforeach
</tbody></table>{{ $ambulances->links() }}</div>
@endsection