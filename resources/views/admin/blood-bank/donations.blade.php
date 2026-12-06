@extends('layouts.admin')
@section('title', 'Blood Donations')
@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Blood Donations</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.blood-stock.index') }}" class="btn btn-outline-primary btn-sm">Stock</a>
        <a href="{{ route('admin.blood-requests.index') }}" class="btn btn-outline-primary btn-sm">Requests</a>
    </div>
</div>
<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input type="search" name="q" class="form-control" style="max-width:240px" placeholder="Search ID / donor / group" value="{{ request('q') }}">
    <select name="status" class="form-select" style="max-width:180px">
        <option value="">All statuses</option>
        @foreach (\App\Models\BloodDonation::statuses() as $s)
            <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Filter</button>
</form>
<div class="stat-card">
<table class="table mb-0 align-middle">
<thead><tr><th>Registration ID</th><th>Donor</th><th>Group</th><th>Preferred date</th><th>Status</th><th></th></tr></thead>
<tbody>
@forelse($donations as $d)
<tr>
<td><strong>{{ $d->registration_number }}</strong></td>
<td>{{ $d->donor_name }}<div class="small text-muted">{{ $d->contact_number }}</div></td>
<td>{{ $d->blood_group }}</td>
<td>{{ $d->preferred_donation_date?->format('d M Y') }}</td>
<td class="text-capitalize">{{ $d->status }}</td>
<td><a href="{{ route('admin.blood-donations.show', $d) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
</tr>
@empty
<tr><td colspan="6" class="text-muted">No donation registrations yet.</td></tr>
@endforelse
</tbody>
</table>
{{ $donations->links() }}
</div>
@endsection
