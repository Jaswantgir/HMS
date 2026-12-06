@extends('layouts.admin')
@section('title', 'System Settings')
@section('content')
<div class="stat-card">
<form method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
@forelse($settings as $group => $items)
<h6 class="text-uppercase text-muted mt-2">{{ $group }}</h6>
@foreach($items as $setting)
<div class="mb-3"><label class="form-label">{{ $setting->key }}</label>
<input name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}"></div>
@endforeach
@empty
<p class="text-muted">No settings found.</p>
@endforelse
<button class="btn btn-primary">Save Settings</button>
</form>
</div>
@endsection