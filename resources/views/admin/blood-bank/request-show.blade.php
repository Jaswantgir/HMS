@extends('layouts.admin')
@section('title', 'Request '.$request->request_number)
@section('content')
<div class="d-flex justify-content-between mb-3"><h5 class="mb-0">{{ $request->request_number }}</h5>
<a href="{{ route('admin.blood-requests.index') }}" class="btn btn-outline-secondary btn-sm">Back</a></div>
<div class="row g-3">
<div class="col-lg-7">
<div class="stat-card p-3">
<div class="row g-3 small">
<div class="col-md-6"><div class="text-muted">Status</div><strong class="text-capitalize">{{ $request->status }}</strong></div>
<div class="col-md-6"><div class="text-muted">Urgency</div><strong class="text-capitalize">{{ $request->urgency }}</strong></div>
<div class="col-md-6"><div class="text-muted">Patient</div><strong>{{ $request->patient_name }} · {{ $request->patient_age }} · {{ $request->gender }}</strong></div>
<div class="col-md-6"><div class="text-muted">Blood</div><strong>{{ $request->blood_group }} × {{ $request->units_required }}</strong></div>
<div class="col-md-6"><div class="text-muted">Required date</div><strong>{{ $request->required_date?->format('d M Y') }}</strong></div>
<div class="col-md-6"><div class="text-muted">Contact</div><strong>{{ $request->patient_contact }}</strong></div>
<div class="col-md-6"><div class="text-muted">Ward</div><strong>{{ $request->hospital_ward }}</strong></div>
<div class="col-md-6"><div class="text-muted">Doctor</div><strong>{{ $request->doctor_name }}</strong></div>
<div class="col-md-6"><div class="text-muted">Attendant</div><strong>{{ $request->attendant_name }} · {{ $request->attendant_contact }}</strong></div>
<div class="col-md-6"><div class="text-muted">Handled by</div><strong>{{ $request->handledBy?->name ?: '—' }}</strong></div>
@if($request->additional_information)
<div class="col-12"><div class="text-muted">Additional info</div><strong>{{ $request->additional_information }}</strong></div>
@endif
</div>
</div>
</div>
<div class="col-lg-5">
<div class="stat-card p-3">
<h6>Update status</h6>
<p class="small text-muted">Fulfillment deducts stock only if enough units are available.</p>
<form method="POST" action="{{ route('admin.blood-requests.status', $request) }}">@csrf @method('PATCH')
<div class="mb-3"><label class="form-label">Status</label>
<select name="status" class="form-select" required>
@foreach(\App\Models\BloodRequest::statuses() as $s)
<option value="{{ $s }}" @selected($request->status===$s)>{{ ucfirst($s) }}</option>
@endforeach
</select></div>
<div class="mb-3"><label class="form-label">Admin notes</label>
<textarea name="admin_notes" class="form-control" rows="3">{{ old('admin_notes', $request->admin_notes) }}</textarea></div>
<button class="btn btn-primary">Save update</button>
</form>
</div>
</div>
</div>
@endsection
