@extends('layouts.admin')
@section('title', 'Edit Report')
@section('content')
<div class="stat-card"><form method="POST" action="{{ route('admin.medical-reports.update', $report) }}">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Patient</label><select name="patient_id" class="form-select" required>@foreach($patients as $p)<option value="{{ $p->id }}" @selected(old('patient_id', $report->patient_id ?? '')==$p->id)>{{ $p->full_name }} ({{ $p->mr_number }})</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Doctor</label><select name="doctor_id" class="form-select"><option value="">—</option>@foreach($doctors as $d)<option value="{{ $d->id }}" @selected(old('doctor_id', $report->doctor_id ?? '')==$d->id)>{{ $d->user?->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Title</label><input name="title" class="form-control" value="{{ old('title', $report->title ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Type</label><select name="report_type" class="form-select">@foreach(['general','lab','imaging','discharge'] as $t)<option value="{{ $t }}" @selected(old('report_type', $report->report_type ?? 'general')===$t)>{{ $t }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Date</label><input type="date" name="report_date" class="form-control" value="{{ old('report_date', isset($report) ? $report->report_date?->format('Y-m-d') : date('Y-m-d')) }}" required></div>
<div class="col-12"><label class="form-label">Summary</label><textarea name="summary" class="form-control" rows="4">{{ old('summary', $report->summary ?? '') }}</textarea></div>
<div class="col-12"><label class="form-label">File Path</label><input name="file_path" class="form-control" value="{{ old('file_path', $report->file_path ?? '') }}"></div>
</div>
<button class="btn btn-primary mt-3">Update</button></form></div>
@endsection