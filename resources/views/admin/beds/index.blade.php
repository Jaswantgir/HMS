@extends('layouts.admin')
@section('title', 'Beds')
@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
<form class="d-flex gap-2" method="GET">
<select name="ward_id" class="form-select"><option value="">All wards</option>@foreach($wards as $w)<option value="{{ $w->id }}" @selected(request('ward_id')==$w->id)>{{ $w->name }}</option>@endforeach</select>
<select name="status" class="form-select"><option value="">All statuses</option>@foreach(['Available','Occupied','Reserved','Maintenance'] as $s)<option @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select>
<button class="btn btn-outline-primary">Filter</button>
</form>
<a href="{{ route('admin.beds.create') }}" class="btn btn-primary">Add Bed</a>
</div>
<div class="stat-card"><table class="table mb-0 align-middle"><thead><tr><th>Code</th><th>Number</th><th>Ward</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($beds as $b)
<tr><td>{{ $b->bed_code }}</td><td>{{ $b->bed_number }}</td><td>{{ $b->ward?->name }}</td>
<td>
<form method="POST" action="{{ route('admin.beds.status', $b) }}" class="d-flex gap-1">@csrf @method('PATCH')
<select name="status" class="form-select form-select-sm" onchange="this.form.submit()">@foreach(['Available','Occupied','Reserved','Maintenance'] as $s)<option @selected($b->status===$s)>{{ $s }}</option>@endforeach</select>
</form>
</td>
<td><a href="{{ route('admin.beds.edit', $b) }}" class="btn btn-sm btn-outline-primary">Edit</a></td></tr>
@endforeach
</tbody></table>{{ $beds->links() }}</div>
@endsection