@extends('layouts.admin')
@section('title', 'Edit User')
@section('content')
<div class="stat-card"><form method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required></div>
<div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Role</label><select name="role" class="form-select" required>@foreach($roles as $role)<option value="{{ $role }}" @selected(old('role', $user->role ?? '')===$role)>{{ $role }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Department</label><input name="department" class="form-control" value="{{ old('department', $user->department ?? '') }}"></div>
<div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" {{ isset($user)?'':'required' }}></div>
@isset($user)<div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>@else<div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>@endisset
<div class="col-12 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" @checked(old('is_active', $user->is_active ?? true))><label for="active" class="form-check-label">Active</label></div>
</div>
<button class="btn btn-primary mt-3">Update</button></form></div>
@endsection