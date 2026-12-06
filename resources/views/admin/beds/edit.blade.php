@extends('layouts.admin')
@section('title', 'Edit Bed')
@section('content')
<div class="stat-card"><form method="POST" action="{{ route('admin.beds.update', $bed) }}">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Ward</label><select name="ward_id" class="form-select" required>@foreach($wards as $w)<option value="{{ $w->id }}" @selected(old('ward_id', $bed->ward_id ?? '')==$w->id)>{{ $w->name }}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Bed Number</label><input name="bed_number" class="form-control" value="{{ old('bed_number', $bed->bed_number ?? '') }}" required></div>
<div class="col-md-3"><label class="form-label">Bed Code</label><input name="bed_code" class="form-control" value="{{ old('bed_code', $bed->bed_code ?? '') }}"></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['Available','Occupied','Reserved','Maintenance'] as $s)<option @selected(old('status', $bed->status ?? 'Available')===$s)>{{ $s }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Daily Charge</label><input type="number" step="0.01" name="daily_charge" class="form-control" value="{{ old('daily_charge', $bed->daily_charge ?? 0) }}"></div>
<div class="col-md-2 form-check mt-4"><input type="checkbox" name="has_ventilator" value="1" class="form-check-input" id="vent" @checked(old('has_ventilator', $bed->has_ventilator ?? false))><label for="vent" class="form-check-label">Ventilator</label></div>
<div class="col-md-2 form-check mt-4"><input type="checkbox" name="is_private" value="1" class="form-check-input" id="priv" @checked(old('is_private', $bed->is_private ?? false))><label for="priv" class="form-check-label">Private</label></div>
</div>
<button class="btn btn-primary mt-3">Update</button></form></div>
@endsection