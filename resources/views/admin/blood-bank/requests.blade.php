@extends('layouts.admin')
@section('title', 'Blood Requests')
@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Blood Requests</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.blood-stock.index') }}" class="btn btn-outline-primary btn-sm">Stock</a>
        <a href="{{ route('admin.blood-donations.index') }}" class="btn btn-outline-primary btn-sm">Donations</a>
    </div>
</div>
<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input type="search" name="q" class="form-control" style="max-width:240px" placeholder="Search ID / patient / group" value="{{ request('q') }}">
    <select name="status" class="form-select" style="max-width:180px">
        <option value="">All statuses</option>
        @foreach (\App\Models\BloodRequest::statuses() as $s)
            <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Filter</button>
</form>
<div class="stat-card">
<table class="table mb-0 align-middle">
<thead><tr><th>Request ID</th><th>Patient</th><th>Group</th><th>Units</th><th>When</th><th>Status</th><th></th></tr></thead>
<tbody>
@forelse($requests as $r)
<tr>
<td><strong>{{ $r->request_number }}</strong></td>
<td>{{ $r->patient_name }}<div class="small text-muted">{{ $r->patient_contact }}</div></td>
<td>{{ $r->blood_group }}</td>
<td>{{ $r->units_required }}</td>
<td>{{ $r->required_date?->format('d M Y') }} · <span class="text-capitalize">{{ $r->urgency }}</span></td>
<td class="text-capitalize">{{ $r->status }}</td>
<td><a href="{{ route('admin.blood-requests.show', $r) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
</tr>
@empty
<tr><td colspan="7" class="text-muted">No blood requests yet.</td></tr>
@endforelse
</tbody>
</table>
{{ $requests->links() }}
</div>
@endsection
