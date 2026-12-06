@extends('layouts.admin')
@section('title', 'Edit Doctor')
@section('content')
<div class="stat-card"><form method="POST" action="{{ route('admin.doctors.update', $doctor) }}">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name', $doctor->user->name ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $doctor->user->email ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $doctor->user->phone ?? '') }}"></div>
<div class="col-md-6"><label class="form-label">Department</label><select name="department_id" class="form-select" required>@foreach($departments as $dep)<option value="{{ $dep->id }}" @selected(old('department_id', $doctor->department_id ?? '')==$dep->id)>{{ $dep->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Specialization</label><input name="specialization" class="form-control" value="{{ old('specialization', $doctor->specialization ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Qualification</label><input name="qualification" class="form-control" value="{{ old('qualification', $doctor->qualification ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Fee</label><input type="number" step="0.01" name="consultation_fee" class="form-control" value="{{ old('consultation_fee', $doctor->consultation_fee ?? 0) }}"></div>
<div class="col-md-4"><label class="form-label">Experience (yrs)</label><input type="number" name="experience_years" class="form-control" value="{{ old('experience_years', $doctor->experience_years ?? 0) }}"></div>
<div class="col-md-4 form-check mt-4"><input type="checkbox" name="is_available" value="1" class="form-check-input" id="is_available" @checked(old('is_available', $doctor->is_available ?? true))><label for="is_available" class="form-check-label">Available</label></div>
<div class="col-12"><label class="form-label">Biography</label><textarea name="biography" class="form-control" rows="3">{{ old('biography', $doctor->biography ?? '') }}</textarea></div>
</div>
<div class="mt-3"><label class="form-label">Slug</label><input name="slug" class="form-control" value="{{ old('slug', $doctor->slug) }}"></div>
<button class="btn btn-primary mt-3">Update</button></form></div>
@endsection