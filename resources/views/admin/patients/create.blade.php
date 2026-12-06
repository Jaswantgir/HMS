@extends('layouts.admin')
@section('title', 'Add Patient')
@section('content')
<div class="stat-card">
<form method="POST" action="{{ route('admin.patients.store') }}">@csrf
<div class="row g-3">
  <div class="col-md-4"><label class="form-label">First Name</label><input name="first_name" class="form-control" value="{{ old('first_name', $patient?->first_name ?? '') }}" required></div>
  <div class="col-md-4"><label class="form-label">Last Name</label><input name="last_name" class="form-control" value="{{ old('last_name', $patient?->last_name ?? '') }}" required></div>
  <div class="col-md-4"><label class="form-label">Father's / Husband's Name</label><input name="father_husband_name" class="form-control" value="{{ old('father_husband_name', $patient?->father_husband_name ?? '') }}"></div>
  @if(session('duplicate_warning'))
  <div class="col-12"><div class="alert alert-warning">Possible duplicates found. Tick Force create to proceed.
    <ul>@foreach(session('duplicate_warning') as $dup)<li>{{ $dup->mr_number }} — {{ $dup->full_name }}</li>@endforeach</ul>
    <label class="form-check"><input type="checkbox" name="force_create" value="1" class="form-check-input"> Force create</label>
  </div></div>
  @endif
  <div class="col-md-4"><label class="form-label">DOB</label><input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', isset($patient) ? $patient?->date_of_birth?->format('Y-m-d') : '') }}" required></div>
  <div class="col-md-4"><label class="form-label">Gender</label><select name="gender" class="form-select" required>@foreach(['Male','Female','Other'] as $g)<option value="{{ $g }}" @selected(old('gender', $patient?->gender ?? '')===$g)>{{ $g }}</option>@endforeach</select></div>
  <div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $patient?->phone ?? '') }}" required></div>
  <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $patient?->email ?? '') }}"></div>
  <div class="col-md-6"><label class="form-label">CNIC</label><input name="cnic" class="form-control" value="{{ old('cnic', $patient?->cnic ?? '') }}"></div>
  <div class="col-md-8"><label class="form-label">Address</label><input name="address" class="form-control" value="{{ old('address', $patient?->address ?? '') }}"></div>
  <div class="col-md-4"><label class="form-label">City</label><input name="city" class="form-control" value="{{ old('city', $patient?->city ?? 'Lahore') }}"></div>
  <div class="col-md-4"><label class="form-label">Blood Group</label><input name="blood_group" class="form-control" value="{{ old('blood_group', $patient?->blood_group ?? '') }}"></div>
  <div class="col-md-4"><label class="form-label">Emergency Contact</label><input name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $patient?->emergency_contact_name ?? '') }}"></div>
  <div class="col-md-4"><label class="form-label">Emergency Phone</label><input name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone', $patient?->emergency_contact_phone ?? '') }}"></div>
  <div class="col-12"><label class="form-label">Allergies</label><textarea name="allergies" class="form-control" rows="2">{{ old('allergies', $patient?->allergies ?? '') }}</textarea></div>
  <div class="col-12"><label class="form-label">Medical History</label><textarea name="medical_history" class="form-control" rows="2">{{ old('medical_history', $patient?->medical_history ?? '') }}</textarea></div>
</div>
<button class="btn btn-primary mt-3">Save Patient</button>
<a href="{{ route('admin.patients.index') }}" class="btn btn-link mt-3">Cancel</a>
</form>
</div>
@endsection