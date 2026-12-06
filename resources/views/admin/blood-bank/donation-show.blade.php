@extends('layouts.admin')
@section('title', 'Donation '.$donation->registration_number)
@section('content')
<div class="d-flex justify-content-between mb-3"><h5 class="mb-0">{{ $donation->registration_number }}</h5>
<a href="{{ route('admin.blood-donations.index') }}" class="btn btn-outline-secondary btn-sm">Back</a></div>
<div class="row g-3">
<div class="col-lg-7">
<div class="stat-card p-3">
<div class="row g-3 small">
<div class="col-md-6"><div class="text-muted">Status</div><strong class="text-capitalize">{{ $donation->status }}</strong></div>
<div class="col-md-6"><div class="text-muted">Blood group</div><strong>{{ $donation->blood_group }}</strong></div>
<div class="col-md-6"><div class="text-muted">Donor</div><strong>{{ $donation->donor_name }} · {{ $donation->age }} · {{ $donation->gender }}</strong></div>
<div class="col-md-6"><div class="text-muted">Contact</div><strong>{{ $donation->contact_number }}</strong></div>
<div class="col-12"><div class="text-muted">Address</div><strong>{{ $donation->address }}</strong></div>
<div class="col-md-6"><div class="text-muted">Previous donation</div><strong>{{ $donation->previous_donation ? 'Yes' : 'No' }}</strong></div>
<div class="col-md-6"><div class="text-muted">Last donation</div><strong>{{ $donation->last_donation_date?->format('d M Y') ?: '—' }}</strong></div>
<div class="col-md-6"><div class="text-muted">Preferred date</div><strong>{{ $donation->preferred_donation_date?->format('d M Y') }}</strong></div>
<div class="col-md-6"><div class="text-muted">Units collected</div><strong>{{ $donation->units_collected ?? '—' }}</strong></div>
@if($donation->additional_information)
<div class="col-12"><div class="text-muted">Additional info</div><strong>{{ $donation->additional_information }}</strong></div>
@endif
</div>
</div>
</div>
<div class="col-lg-5">
<div class="stat-card p-3">
<h6>Update donation</h6>
<p class="small text-muted">Marking as completed adds units to stock after verification.</p>
<form method="POST" action="{{ route('admin.blood-donations.status', $donation) }}">@csrf @method('PATCH')
<div class="mb-3"><label class="form-label">Status</label>
<select name="status" class="form-select" required>
@foreach(\App\Models\BloodDonation::statuses() as $s)
<option value="{{ $s }}" @selected($donation->status===$s)>{{ ucfirst($s) }}</option>
@endforeach
</select></div>
<div class="mb-3"><label class="form-label">Units collected</label>
<input type="number" name="units_collected" class="form-control" min="1" max="5" value="{{ old('units_collected', $donation->units_collected ?? 1) }}"></div>
<div class="mb-3"><label class="form-label">Admin notes</label>
<textarea name="admin_notes" class="form-control" rows="3">{{ old('admin_notes', $donation->admin_notes) }}</textarea></div>
<button class="btn btn-primary">Save update</button>
</form>
</div>
</div>
</div>
@endsection
