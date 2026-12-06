@extends('layouts.admin')
@section('title', 'Visitor Pass '.$pass->pass_number)
@section('content')
<div class="stat-card text-center" style="max-width:480px;margin:0 auto">
  <h4>{{ $pass->visitor_name }}</h4>
  <div class="text-muted mb-3">{{ $pass->pass_number }} · {{ str_replace('_',' ', $pass->pass_type) }}</div>
  <img src="{{ $qrDataUrl }}" alt="Visitor QR" class="img-fluid mb-3" style="max-width:220px">
  <div class="small">
    <div>Patient: {{ $pass->patient?->full_name }} ({{ $pass->patient?->mr_number }})</div>
    <div>Admission: {{ $pass->admission?->admission_number }} · {{ $pass->admission?->ward?->name }}</div>
    <div>Valid until: {{ $pass->valid_until?->format('d M Y H:i') ?: 'Admission end' }}</div>
    <div>Status: {{ $pass->status }}</div>
  </div>
  <a href="{{ route('admin.visitors.dashboard') }}" class="btn btn-outline-primary mt-3">Back to Dashboard</a>
</div>
@endsection
