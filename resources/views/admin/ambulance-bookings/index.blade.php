@extends('layouts.admin')
@section('title', 'Ambulance Bookings')
@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Ambulance Bookings</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.ambulance-fleet.index') }}" class="btn btn-outline-primary btn-sm">Fleet</a>
        <a href="{{ route('admin.ambulances.index') }}" class="btn btn-outline-secondary btn-sm">Pre-arrivals</a>
    </div>
</div>

<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input type="search" name="q" class="form-control" style="max-width:240px" placeholder="Search booking / patient / phone" value="{{ request('q') }}">
    <select name="status" class="form-select" style="max-width:180px">
        <option value="">All statuses</option>
        @foreach (\App\Models\AmbulanceBooking::statuses() as $s)
            <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Filter</button>
</form>

<div class="stat-card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Patient</th>
                    <th>Ambulance</th>
                    <th>When</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $b)
                    <tr>
                        <td><strong>{{ $b->booking_number }}</strong></td>
                        <td>
                            {{ $b->patient_name }}
                            <div class="small text-muted">{{ $b->contact_number }}</div>
                        </td>
                        <td>
                            @if ($b->ambulance)
                                {{ $b->ambulance->code }}
                                <div class="small text-muted">{{ $b->ambulance->type }}</div>
                            @else
                                <span class="text-muted">{{ $b->required_ambulance_type ?: 'Unassigned' }}</span>
                            @endif
                        </td>
                        <td>{{ $b->booking_at?->format('d M Y H:i') }}</td>
                        <td><span class="badge text-bg-secondary text-capitalize">{{ $b->status }}</span></td>
                        <td><a href="{{ route('admin.ambulance-bookings.show', $b) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">No ambulance bookings yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $bookings->links() }}
</div>
@endsection
