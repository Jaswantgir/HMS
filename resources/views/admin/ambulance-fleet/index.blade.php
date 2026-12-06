@extends('layouts.admin')
@section('title', 'Ambulance Fleet')
@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Ambulance Fleet</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.ambulance-bookings.index') }}" class="btn btn-outline-primary btn-sm">Bookings</a>
        <a href="{{ route('admin.ambulances.index') }}" class="btn btn-outline-secondary btn-sm">Pre-arrivals</a>
        <a href="{{ route('admin.ambulance-fleet.create') }}" class="btn btn-primary btn-sm">Add Ambulance</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="stat-card p-3"><div class="small text-muted">Total</div><div class="fs-4 fw-bold">{{ $summary['total'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card p-3"><div class="small text-muted">Available</div><div class="fs-4 fw-bold text-success">{{ $summary['available'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card p-3"><div class="small text-muted">Booked</div><div class="fs-4 fw-bold text-warning">{{ $summary['booked'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card p-3"><div class="small text-muted">Unavailable</div><div class="fs-4 fw-bold text-danger">{{ $summary['unavailable'] }}</div></div></div>
</div>

<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <select name="status" class="form-select" style="max-width:180px">
        <option value="">All statuses</option>
        @foreach (\App\Models\Ambulance::statuses() as $s)
            <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <select name="type" class="form-select" style="max-width:220px">
        <option value="">All types</option>
        @foreach (\App\Models\Ambulance::types() as $t)
            <option value="{{ $t }}" @selected(request('type')===$t)>{{ $t }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Filter</button>
</form>

<div class="stat-card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ambulances as $a)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $a->imageUrl() }}" alt="" width="56" height="40" style="object-fit:cover;border-radius:6px;">
                                <div>
                                    <strong>{{ $a->name }}</strong>
                                    <div class="small text-muted">{{ $a->code }} · {{ $a->vehicle_number }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $a->type }}</td>
                        <td>{{ $a->location ?: '—' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.ambulance-fleet.status', $a) }}">@csrf @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    @foreach (\App\Models\Ambulance::statuses() as $s)
                                        <option value="{{ $s }}" @selected($a->status===$s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td><a href="{{ route('admin.ambulance-fleet.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">No ambulance units yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $ambulances->links() }}
</div>
@endsection
