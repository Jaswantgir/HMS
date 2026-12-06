@extends('layouts.admin')
@section('title', 'Doctor Consultation')
@section('content')
<div class="stat-card mb-3">
  <h4 class="mb-1">{{ $opd->patient?->full_name }}</h4>
  <div class="text-muted">{{ $opd->patient?->mr_number }} · {{ $opd->token_number }} · Allergies: {{ $opd->patient?->allergies ?: 'None' }}</div>
</div>

@if($opd->patient?->consultations?->isNotEmpty())
<div class="stat-card mb-3">
  <h6>Previous Consultations</h6>
  <ul class="small mb-0">
    @foreach($opd->patient->consultations as $prev)
      <li>{{ $prev->created_at?->format('d M Y') }} — {{ $prev->diagnosis ?: 'No diagnosis' }}</li>
    @endforeach
  </ul>
</div>
@endif

<div class="stat-card">
<form method="POST" action="{{ route('admin.opd.consult.save', $opd) }}">@csrf
  <div class="row g-3">
    <div class="col-12"><label class="form-label">Current Complaints</label><textarea name="chief_complaint" class="form-control" rows="2">{{ old('chief_complaint', $consultation?->chief_complaint) }}</textarea></div>
    <div class="col-12"><label class="form-label">Symptoms</label><textarea name="symptoms" class="form-control" rows="2">{{ old('symptoms', $consultation?->symptoms) }}</textarea></div>
    <div class="col-md-3"><label class="form-label">Blood Pressure</label><input name="blood_pressure" class="form-control" placeholder="120/80" value="{{ old('blood_pressure', $vitals?->blood_pressure) }}"></div>
    <div class="col-md-3"><label class="form-label">Temperature</label><input name="temperature" type="number" step="0.1" class="form-control" value="{{ old('temperature', $vitals?->temperature) }}"></div>
    <div class="col-md-3"><label class="form-label">Pulse</label><input name="pulse" type="number" class="form-control" value="{{ old('pulse', $vitals?->heart_rate) }}"></div>
    <div class="col-md-3"><label class="form-label">Weight (kg)</label><input name="weight" type="number" step="0.01" class="form-control" value="{{ old('weight', $vitals?->weight) }}"></div>
    <div class="col-12"><label class="form-label">Examination Notes</label><textarea name="examination_notes" class="form-control" rows="2">{{ old('examination_notes', $consultation?->examination_notes) }}</textarea></div>
    <div class="col-12"><label class="form-label">Diagnosis</label><textarea name="diagnosis" class="form-control" rows="2">{{ old('diagnosis', $consultation?->diagnosis) }}</textarea></div>
    <div class="col-12"><label class="form-label">Clinical Notes</label><textarea name="clinical_notes" class="form-control" rows="2">{{ old('clinical_notes', $consultation?->clinical_notes) }}</textarea></div>
    <div class="col-12"><label class="form-label">Treatment Plan</label><textarea name="treatment_plan" class="form-control" rows="2">{{ old('treatment_plan', $consultation?->treatment_plan) }}</textarea></div>
    <div class="col-md-4"><label class="form-label">Follow-up Date</label><input type="date" name="follow_up_date" class="form-control" value="{{ old('follow_up_date', $consultation?->follow_up_date?->format('Y-m-d')) }}"></div>
    <div class="col-md-8"><label class="form-label">Prescription Instructions</label><input name="prescription_instructions" class="form-control" value="{{ old('prescription_instructions', $prescription?->instructions) }}"></div>
  </div>

  <h6 class="mt-4">Prescription</h6>
  <div id="meds">
    @php $items = old('medicines', $prescription?->items?->toArray() ?? [['medicine_name'=>'','dosage'=>'','frequency'=>'','duration'=>'']]); @endphp
    @foreach($items as $i => $item)
    <div class="row g-2 mb-2 med-row">
      <div class="col-md-3"><input name="medicines[{{ $i }}][medicine_name]" class="form-control" placeholder="Medicine" value="{{ $item['medicine_name'] ?? '' }}"></div>
      <div class="col-md-2"><input name="medicines[{{ $i }}][dosage]" class="form-control" placeholder="Dosage" value="{{ $item['dosage'] ?? '' }}"></div>
      <div class="col-md-2"><input name="medicines[{{ $i }}][frequency]" class="form-control" placeholder="Frequency" value="{{ $item['frequency'] ?? '' }}"></div>
      <div class="col-md-2"><input name="medicines[{{ $i }}][duration]" class="form-control" placeholder="Duration" value="{{ $item['duration'] ?? '' }}"></div>
      <div class="col-md-3"><input name="medicines[{{ $i }}][instructions]" class="form-control" placeholder="Instructions" value="{{ $item['instructions'] ?? '' }}"></div>
    </div>
    @endforeach
  </div>
  <button type="button" class="btn btn-sm btn-outline-secondary" id="add-med">Add medicine</button>

  <div class="mt-4 d-flex gap-2">
    <button class="btn btn-outline-primary" name="complete" value="0">Save Draft</button>
    <button class="btn btn-primary" name="complete" value="1">Complete Consultation</button>
    <a href="{{ route('admin.opd.show', $opd) }}" class="btn btn-link">Cancel</a>
  </div>
</form>
</div>
@endsection
@push('scripts')
<script>
let idx={{ count($items) }};
document.getElementById('add-med').onclick=()=>{
  const wrap=document.getElementById('meds');
  const div=document.createElement('div');
  div.className='row g-2 mb-2 med-row';
  div.innerHTML=`<div class="col-md-3"><input name="medicines[${idx}][medicine_name]" class="form-control" placeholder="Medicine"></div>
  <div class="col-md-2"><input name="medicines[${idx}][dosage]" class="form-control" placeholder="Dosage"></div>
  <div class="col-md-2"><input name="medicines[${idx}][frequency]" class="form-control" placeholder="Frequency"></div>
  <div class="col-md-2"><input name="medicines[${idx}][duration]" class="form-control" placeholder="Duration"></div>
  <div class="col-md-3"><input name="medicines[${idx}][instructions]" class="form-control" placeholder="Instructions"></div>`;
  wrap.appendChild(div);idx++;
};
</script>
@endpush
