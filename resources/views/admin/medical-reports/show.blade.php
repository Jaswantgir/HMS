@extends('layouts.admin')
@section('title', 'Report')
@section('content')
<div class="stat-card">
<h4>{{ $report->title }}</h4>
<p class="text-muted">{{ $report->report_number }} · {{ $report->report_type }} · {{ $report->report_date?->format('d M Y') }}</p>
<p><strong>Patient:</strong> {{ $report->patient?->full_name }}</p>
<p><strong>Doctor:</strong> {{ $report->doctor?->user?->name ?: '—' }}</p>
<p>{{ $report->summary }}</p>
@if($report->file_path)<p><a href="{{ asset('storage/'.$report->file_path) }}" target="_blank">Open file</a></p>@endif
<a href="{{ route('admin.medical-reports.edit', $report) }}" class="btn btn-outline-primary">Edit</a>
</div>
@endsection