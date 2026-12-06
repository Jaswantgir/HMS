@extends('layouts.admin')
@section('title', $mode === 'create' ? 'Add Blood Stock' : 'Edit Blood Stock')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">{{ $mode === 'create' ? 'Add Blood Stock' : 'Edit '.$stock->blood_group }}</h5>
    <a href="{{ route('admin.blood-stock.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>
<div class="stat-card p-3">
<form method="POST" action="{{ $mode === 'create' ? route('admin.blood-stock.store') : route('admin.blood-stock.update', $stock) }}">
@csrf
@if($mode==='edit') @method('PUT') @endif
<div class="row g-3">
@if($mode==='create')
<div class="col-md-4"><label class="form-label">Blood group *</label>
<select name="blood_group" class="form-select" required>
@foreach(\App\Models\BloodStock::GROUPS as $g)
<option value="{{ $g }}" @selected(old('blood_group')===$g)>{{ $g }}</option>
@endforeach
</select></div>
@endif
<div class="col-md-4"><label class="form-label">Units available *</label>
<input type="number" name="units_available" class="form-control" min="0" required value="{{ old('units_available', $stock->units_available ?? 0) }}"></div>
<div class="col-md-4"><label class="form-label">Low stock threshold *</label>
<input type="number" name="low_stock_threshold" class="form-control" min="0" required value="{{ old('low_stock_threshold', $stock->low_stock_threshold ?? 3) }}"></div>
<div class="col-12"><label class="form-label">Notes</label>
<textarea name="notes" class="form-control" rows="2">{{ old('notes', $stock->notes) }}</textarea></div>
<div class="col-12"><div class="form-check">
<input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $stock->is_active ?? true))>
<label class="form-check-label" for="is_active">Active on public site</label>
</div></div>
<div class="col-12"><button class="btn btn-primary">{{ $mode==='create' ? 'Create' : 'Save changes' }}</button></div>
</div>
</form>
</div>
@endsection
