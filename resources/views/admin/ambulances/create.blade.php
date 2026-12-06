@extends('layouts.admin')
@section('title', 'Log Ambulance')
@section('content')
<div class="stat-card">
<form method="POST" action="{{ route('admin.ambulances.store') }}">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Patient Name</label><input name="patient_name" class="form-control" value="{{ old('patient_name') }}"></div>
<div class="col-md-6"><label class="form-label">Patient Reference</label><input name="patient_reference" class="form-control" value="{{ old('patient_reference') }}"></div>
<div class="col-md-6"><label class="form-label">Ambulance Contact</label><input name="ambulance_contact" class="form-control" required value="{{ old('ambulance_contact') }}"></div>
<div class="col-md-6"><label class="form-label">Estimated Arrival</label><input type="datetime-local" name="estimated_arrival" class="form-control" required value="{{ old('estimated_arrival') }}"></div>
<div class="col-md-6"><label class="form-label">Required Specialist</label><input name="required_specialist" class="form-control" value="{{ old('required_specialist') }}"></div>
<div class="col-md-6"><label class="form-label">Required Facility</label><input name="required_facility" class="form-control" value="{{ old('required_facility') }}"></div>
<div class="col-12"><label class="form-label">Emergency Condition</label><textarea name="emergency_condition" class="form-control" rows="4" required>{{ old('emergency_condition') }}</textarea></div>
</div>
<button class="btn btn-primary mt-3">Submit</button>
</form>
</div>
@endsection