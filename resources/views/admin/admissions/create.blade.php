@extends('layouts.admin')
@section('title', 'Admit Patient')
@section('content')
<div class="stat-card">
  <p class="text-muted">Emergency and ward admissions are allowed for guest patients. Complete registration later without delaying care.</p>
  <form method="POST" action="{{ route('admin.admissions.store') }}">@csrf
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Patient</label>
        <select name="patient_id" class="form-select" required>
          <option value="">Select patient</option>
          @foreach($patients as $p)
            <option value="{{ $p->id }}" @selected(old('patient_id', $patient?->id)==$p->id)>{{ $p->mr_number }} — {{ $p->full_name }} {{ $p->is_guest ? '(Guest)' : '' }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Doctor</label>
        <select name="doctor_id" class="form-select" required>
          @foreach($doctors as $d)
            <option value="{{ $d->id }}" @selected(old('doctor_id')==$d->id)>{{ $d->user?->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Department</label>
        <select name="department_id" class="form-select" required>
          @foreach($departments as $dep)
            <option value="{{ $dep->id }}" @selected(old('department_id')==$dep->id)>{{ $dep->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Ward</label>
        <select name="ward_id" id="ward_id" class="form-select" required>
          @foreach($wards as $w)
            <option value="{{ $w->id }}" @selected(old('ward_id')==$w->id)>{{ $w->name }} ({{ $w->ward_type }})</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Bed</label>
        <select name="bed_id" id="bed_id" class="form-select" required>
          @foreach($wards as $w)
            @foreach($w->beds as $b)
              <option value="{{ $b->id }}" data-ward="{{ $w->id }}" @selected(old('bed_id')==$b->id)>{{ $w->name }} — {{ $b->bed_number }}</option>
            @endforeach
          @endforeach
        </select>
      </div>
      <div class="col-12"><label class="form-label">Admission Reason</label><textarea name="admission_reason" class="form-control" rows="3" required>{{ old('admission_reason') }}</textarea></div>
    </div>
    <button class="btn btn-primary mt-3">Admit Patient</button>
    <a href="{{ route('admin.admissions.index') }}" class="btn btn-link mt-3">Cancel</a>
  </form>
</div>
@endsection
@push('scripts')
<script>
const ward=document.getElementById('ward_id');
const bed=document.getElementById('bed_id');
function filterBeds(){
  const w=ward.value;
  [...bed.options].forEach(o=>{
    if(!o.value) return;
    o.hidden = o.dataset.ward !== w;
  });
  const first=[...bed.options].find(o=>o.value && !o.hidden);
  if(first) bed.value=first.value;
}
ward.addEventListener('change', filterBeds); filterBeds();
</script>
@endpush
