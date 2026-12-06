@extends('layouts.admin')
@section('title', 'Booking '.$booking->booking_number)
@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Booking {{ $booking->booking_number }}</h5>
    <a href="{{ route('admin.ambulance-bookings.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="stat-card p-3 mb-3">
            <h6 class="mb-3">Booking details</h6>
            <div class="row g-3 small">
                <div class="col-md-6"><div class="text-muted">Status</div><strong class="text-capitalize">{{ $booking->status }}</strong></div>
                <div class="col-md-6"><div class="text-muted">Requested for</div><strong>{{ $booking->booking_at?->format('d M Y H:i') }}</strong></div>
                <div class="col-md-6"><div class="text-muted">Patient</div><strong>{{ $booking->patient_name }} · {{ $booking->patient_age }} · {{ $booking->gender }}</strong></div>
                <div class="col-md-6"><div class="text-muted">Emergency type</div><strong>{{ $booking->emergency_type }}</strong></div>
                <div class="col-md-6"><div class="text-muted">Contact</div><strong>{{ $booking->contact_number }}</strong></div>
                <div class="col-md-6"><div class="text-muted">Emergency contact</div><strong>{{ $booking->emergency_contact }}</strong></div>
                <div class="col-12"><div class="text-muted">Pickup</div><strong>{{ $booking->pickup_address }}</strong></div>
                <div class="col-12"><div class="text-muted">Destination</div><strong>{{ $booking->destination_address }}</strong></div>
                <div class="col-md-6"><div class="text-muted">Booked by</div><strong>{{ $booking->booker_name }} ({{ $booking->booker_relationship }})</strong></div>
                <div class="col-md-6"><div class="text-muted">Required type</div><strong>{{ $booking->required_ambulance_type }}</strong></div>
                @if ($booking->medical_information)
                    <div class="col-12"><div class="text-muted">Medical information</div><strong>{{ $booking->medical_information }}</strong></div>
                @endif
                <div class="col-md-6"><div class="text-muted">Handled by</div><strong>{{ $booking->handledBy?->name ?: '—' }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="stat-card p-3">
            <h6 class="mb-3">Update status</h6>
            <form method="POST" action="{{ route('admin.ambulance-bookings.status', $booking) }}">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label">Assigned ambulance</label>
                    <select name="ambulance_id" class="form-select">
                        <option value="">Keep current / unassigned</option>
                        @foreach ($ambulances as $unit)
                            <option value="{{ $unit->id }}" @selected((int) $booking->ambulance_id === (int) $unit->id)>
                                {{ $unit->code }} — {{ $unit->name }} ({{ $unit->status }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach (\App\Models\AmbulanceBooking::statuses() as $s)
                            <option value="{{ $s }}" @selected($booking->status===$s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin notes</label>
                    <textarea name="admin_notes" class="form-control" rows="3">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                </div>
                <button class="btn btn-primary">Save update</button>
            </form>
        </div>
    </div>
</div>
@endsection
