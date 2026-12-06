@extends('layouts.admin')
@section('title', 'Website Settings')
@section('content')
<ul class="nav nav-tabs mb-3">
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.services') }}">Services</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.testimonials') }}">Testimonials</a></li>
<li class="nav-item"><a class="nav-link active" href="{{ route('admin.website.settings') }}">Settings</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.messages') }}">Messages</a></li>
</ul>
<div class="stat-card">
<form method="POST" action="{{ route('admin.website.settings.update') }}">@csrf @method('PUT')
@forelse($settings as $group => $items)
<h6 class="text-uppercase text-muted">{{ $group }}</h6>
@foreach($items as $setting)
<div class="mb-3"><label class="form-label">{{ $setting->key }}</label>
<input name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}"></div>
@endforeach
@empty
<p class="text-muted">No website settings yet. Seed system_settings first.</p>
@endforelse
<button class="btn btn-primary">Save</button>
</form>
</div>
@endsection