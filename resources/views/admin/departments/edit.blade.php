@extends('layouts.admin')
@section('title', 'Edit Department')
@section('content')
<div class="stat-card"><form method="POST" action="{{ route('admin.departments.update', $department) }}">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name', $department->name ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Code</label><input name="code" class="form-control" value="{{ old('code', $department->code ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Sort</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $department->sort_order ?? 0) }}"></div>
<div class="col-md-6"><label class="form-label">Icon class</label><input name="icon" class="form-control" value="{{ old('icon', $department->icon ?? '') }}" placeholder="fa-heart-pulse"></div>
<div class="col-md-6 form-check mt-4"><input type="checkbox" class="form-check-input" name="is_active" value="1" id="is_active" @checked(old('is_active', $department->is_active ?? true))><label class="form-check-label" for="is_active">Active</label></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $department->description ?? '') }}</textarea></div>
</div>
<button class="btn btn-primary mt-3">Update</button></form></div>
@endsection