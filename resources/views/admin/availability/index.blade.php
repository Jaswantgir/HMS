@extends('layouts.admin')
@section('title', 'Hospital Availability')
@section('content')
<form method="POST" action="{{ route('admin.availability.sync') }}" class="mb-3">@csrf
<button class="btn btn-outline-primary">Sync from beds</button>
</form>
@foreach($items as $item)
<div class="stat-card mb-3">
<form method="POST" action="{{ route('admin.availability.update', $item) }}" class="row g-2 align-items-end">@csrf @method('PUT')
<div class="col-md-3"><strong>{{ $item->label }}</strong><div class="small text-muted">{{ $item->resource_type }}</div></div>
<div class="col-md-2"><label class="form-label">Total</label><input type="number" name="total" class="form-control" value="{{ $item->total }}"></div>
<div class="col-md-2"><label class="form-label">Available</label><input type="number" name="available" class="form-control" value="{{ $item->available }}"></div>
<div class="col-md-2"><label class="form-label">Status</label><input name="status" class="form-control" value="{{ $item->status }}"></div>
<div class="col-md-2 form-check mt-4"><input type="checkbox" name="is_manual_override" value="1" class="form-check-input" id="ov{{ $item->id }}" @checked($item->is_manual_override)><label class="form-check-label" for="ov{{ $item->id }}">Manual</label></div>
<div class="col-md-1"><button class="btn btn-primary w-100">Save</button></div>
<div class="col-12"><input name="notes" class="form-control form-control-sm" placeholder="Notes" value="{{ $item->notes }}"></div>
</form>
</div>
@endforeach
@endsection