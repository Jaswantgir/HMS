@extends('layouts.admin')
@section('title', 'Emergency Requests')
@section('content')
<form method="GET" class="mb-3 d-flex gap-2">
<select name="status" class="form-select w-auto"><option value="">All</option>@foreach(['new','under_review','accepted','rejected','patient_arrived','completed'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select>
<button class="btn btn-outline-primary">Filter</button>
</form>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>#</th><th>Patient</th><th>Type</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($requests as $r)
<tr><td>{{ $r->request_number }}</td><td>{{ $r->patient_name }}</td><td>{{ $r->emergency_type }}</td><td>{{ $r->status }}</td>
<td><a href="{{ route('admin.emergency-requests.show', $r) }}" class="btn btn-sm btn-outline-primary">Open</a></td></tr>
@endforeach
</tbody></table>{{ $requests->links() }}</div>
@endsection