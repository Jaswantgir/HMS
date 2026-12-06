@extends('layouts.admin')
@section('title', 'Convert Guest Patient')
@section('content')
<div class="stat-card mb-3">
  <h4 class="mb-1">Register Guest Patient</h4>
  <div class="text-muted">Temp ref: {{ $patient->mr_number }} · {{ $patient->full_name }} · {{ $patient->phone }}</div>
</div>

@if($matches->isNotEmpty())
<div class="alert alert-warning">
  <strong>Possible existing records found.</strong> You can link this visit history to an existing MR instead of creating a new one.
  <ul class="mb-0 mt-2">
    @foreach($matches as $m)
      <li>{{ $m->full_name }} — {{ $m->mr_number }} ({{ $m->is_guest ? 'Guest' : 'Registered' }}) · {{ $m->phone }}</li>
    @endforeach
  </ul>
</div>
@endif

<div class="stat-card">
<form method="POST" action="{{ route('admin.patients.convert.submit', $patient) }}">@csrf
  <div class="mb-3">
    <label class="form-label">Conversion Mode</label>
    <select name="mode" id="mode" class="form-select" required>
      <option value="new">Create new permanent MR</option>
      <option value="link" @disabled($matches->where('is_guest', false)->isEmpty())>Link to existing registered patient</option>
    </select>
  </div>
  <div class="mb-3" id="link-box" style="display:none">
    <label class="form-label">Existing Patient</label>
    <select name="link_patient_id" class="form-select">
      @foreach($matches->where('is_guest', false) as $m)
        <option value="{{ $m->id }}">{{ $m->mr_number }} — {{ $m->full_name }}</option>
      @endforeach
    </select>
  </div>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">First Name</label><input name="first_name" class="form-control" value="{{ old('first_name', $patient->first_name) }}" required></div>
    <div class="col-md-6"><label class="form-label">Last Name</label><input name="last_name" class="form-control" value="{{ old('last_name', $patient->last_name) }}" required></div>
    <div class="col-md-6"><label class="form-label">Father's / Husband's Name</label><input name="father_husband_name" class="form-control" value="{{ old('father_husband_name', $patient->father_husband_name) }}"></div>
    <div class="col-md-3"><label class="form-label">DOB</label><input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}" required></div>
    <div class="col-md-3"><label class="form-label">Gender</label><select name="gender" class="form-select" required>@foreach(['Male','Female','Other'] as $g)<option value="{{ $g }}" @selected(old('gender', $patient->gender)===$g)>{{ $g }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}" required></div>
    <div class="col-md-4"><label class="form-label">CNIC</label><input name="cnic" class="form-control" value="{{ old('cnic', $patient->cnic) }}"></div>
    <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $patient->email) }}"></div>
    <div class="col-md-8"><label class="form-label">Address</label><input name="address" class="form-control" value="{{ old('address', $patient->address) }}"></div>
    <div class="col-md-4"><label class="form-label">City</label><input name="city" class="form-control" value="{{ old('city', $patient->city ?? 'Lahore') }}"></div>
    <div class="col-md-4"><label class="form-label">Emergency Contact</label><input name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}"></div>
    <div class="col-md-4"><label class="form-label">Emergency Phone</label><input name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}"></div>
    <div class="col-md-4"><label class="form-label">Blood Group</label><input name="blood_group" class="form-control" value="{{ old('blood_group', $patient->blood_group) }}"></div>
    <div class="col-12"><label class="form-label">Allergies</label><textarea name="allergies" class="form-control" rows="2">{{ old('allergies', $patient->allergies) }}</textarea></div>
    <div class="col-12"><label class="form-label">Medical History</label><textarea name="medical_history" class="form-control" rows="2">{{ old('medical_history', $patient->medical_history) }}</textarea></div>
  </div>
  <button class="btn btn-primary mt-3">Complete Registration</button>
  <a href="{{ route('admin.patients.show', $patient) }}" class="btn btn-link mt-3">Cancel</a>
</form>
</div>
@endsection
@push('scripts')
<script>
const mode=document.getElementById('mode');
const box=document.getElementById('link-box');
function sync(){box.style.display=mode.value==='link'?'block':'none';}
mode.addEventListener('change',sync);sync();
</script>
@endpush
