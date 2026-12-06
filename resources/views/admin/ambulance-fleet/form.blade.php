@extends('layouts.admin')
@section('title', $mode === 'create' ? 'Add Ambulance' : 'Edit Ambulance')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">{{ $mode === 'create' ? 'Add Ambulance' : 'Edit Ambulance' }}</h5>
    <a href="{{ route('admin.ambulance-fleet.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="stat-card p-3">
    <form method="POST"
          action="{{ $mode === 'create' ? route('admin.ambulance-fleet.store') : route('admin.ambulance-fleet.update', $ambulance) }}"
          enctype="multipart/form-data">
        @csrf
        @if ($mode === 'edit') @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Code *</label>
                <input name="code" class="form-control" required value="{{ old('code', $ambulance->code) }}">
            </div>
            <div class="col-md-8">
                <label class="form-label">Name *</label>
                <input name="name" class="form-control" required value="{{ old('name', $ambulance->name) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Type *</label>
                <select name="type" class="form-select" required>
                    @foreach (\App\Models\Ambulance::types() as $t)
                        <option value="{{ $t }}" @selected(old('type', $ambulance->type)===$t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status *</label>
                <select name="status" class="form-select" required>
                    @foreach (\App\Models\Ambulance::statuses() as $s)
                        <option value="{{ $s }}" @selected(old('status', $ambulance->status)===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Vehicle number</label>
                <input name="vehicle_number" class="form-control" value="{{ old('vehicle_number', $ambulance->vehicle_number) }}">
            </div>
            <div class="col-md-8">
                <label class="form-label">Location</label>
                <input name="location" class="form-control" value="{{ old('location', $ambulance->location) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sort order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $ambulance->sort_order ?? 0) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description', $ambulance->description) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Equipment (comma or new-line separated)</label>
                <textarea name="equipment_text" class="form-control" rows="3">{{ old('equipment_text', implode("\n", $ambulance->equipment ?? [])) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if ($ambulance->image_path)
                    <div class="mt-2"><img src="{{ $ambulance->imageUrl() }}" alt="" height="70" style="border-radius:6px;object-fit:cover;"></div>
                @endif
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $ambulance->is_active ?? true))>
                    <label class="form-check-label" for="is_active">Active (visible on public site)</label>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-primary">{{ $mode === 'create' ? 'Create' : 'Save changes' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
