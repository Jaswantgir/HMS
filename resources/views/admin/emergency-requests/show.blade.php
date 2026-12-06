@extends('layouts.admin')
@section('title', 'Emergency Request')
@section('content')
<div class="stat-card mb-3">
<h4>{{ $request->request_number }}</h4>
<p><strong>{{ $request->patient_name }}</strong> · {{ $request->contact_number }}</p>
<p><span class="badge text-bg-secondary text-capitalize">{{ $request->status }}</span></p>
<p>{{ $request->emergency_type }} · {{ $request->required_facility ?: 'No facility / service specified' }}</p>
@if ($request->current_location)
<p><strong>Current location:</strong> {{ $request->current_location }}</p>
@endif
<p>{{ $request->patient_condition }}</p>
<p class="text-muted">ETA: {{ $request->estimated_arrival?->format('d M Y H:i') ?: '—' }}</p>
<p class="small text-muted mb-0">Request remains pending until staff accepts or rejects it.</p>
</div>
<div class="stat-card">
<form method="POST" action="{{ route('admin.emergency-requests.status', $request) }}">@csrf @method('PATCH')
<label class="form-label">Status</label>
<select name="status" class="form-select mb-2">@foreach(['new','under_review','accepted','rejected','patient_arrived','completed'] as $s)<option value="{{ $s }}" @selected($request->status===$s)>{{ $s }}</option>@endforeach</select>
<label class="form-label">Staff Notes</label>
<textarea name="staff_notes" class="form-control mb-3" rows="3">{{ $request->staff_notes }}</textarea>
<button class="btn btn-primary">Update</button>
</form>
</div>
@endsection