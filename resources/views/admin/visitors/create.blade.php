@extends('layouts.admin')
@section('title', 'Issue Visitor Pass')
@section('content')
<div class="stat-card" style="max-width:720px">
  <p class="text-muted">Temporary visitor passes are admission-linked. No permanent visitor accounts are created.</p>
  <form method="POST" action="{{ route('admin.visitors.store') }}">@csrf
    <div class="mb-3">
      <label class="form-label">Admission</label>
      <select name="admission_id" class="form-select" required>
        @foreach($admissions as $a)
          <option value="{{ $a->id }}" @selected(old('admission_id', $admission?->id)==$a->id)>
            {{ $a->admission_number }} — {{ $a->patient?->full_name }} ({{ $a->ward?->name }})
          </option>
        @endforeach
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Visitor Name</label><input name="visitor_name" class="form-control" required value="{{ old('visitor_name') }}"></div>
    <div class="mb-3"><label class="form-label">Mobile</label><input name="visitor_phone" class="form-control" value="{{ old('visitor_phone') }}"></div>
    <div class="mb-3"><label class="form-label">Relationship</label><input name="relationship" class="form-control" value="{{ old('relationship') }}"></div>
    <button class="btn btn-primary">Generate QR Pass</button>
    <a href="{{ route('admin.visitors.dashboard') }}" class="btn btn-link">Cancel</a>
  </form>
</div>
@endsection
