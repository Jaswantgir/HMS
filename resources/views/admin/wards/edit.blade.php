@extends('layouts.admin')
@section('title', 'Edit Ward')
@section('content')
<div class="stat-card"><form method="POST" action="{{ route('admin.wards.update', $ward) }}">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name', $ward->name ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Type</label><input name="ward_type" class="form-control" value="{{ old('ward_type', $ward->ward_type ?? 'General') }}" required></div>
<div class="col-md-3"><label class="form-label">Total Beds</label><input type="number" name="total_beds" class="form-control" value="{{ old('total_beds', $ward->total_beds ?? 0) }}"></div>
<div class="col-md-6"><label class="form-label">Department</label><select name="department_id" class="form-select"><option value="">—</option>@foreach($departments as $d)<option value="{{ $d->id }}" @selected(old('department_id', $ward->department_id ?? '')==$d->id)>{{ $d->name }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control">{{ old('description', $ward->description ?? '') }}</textarea></div>
</div>
<button class="btn btn-primary mt-3">Update</button></form></div>
@endsection