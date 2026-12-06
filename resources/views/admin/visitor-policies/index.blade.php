@extends('layouts.admin')
@section('title', 'Visitor Policies & Settings')
@section('content')
<div class="stat-card mb-3">
  <h5>Patient / QR / Pass Settings</h5>
  <form method="POST" action="{{ route('admin.visitor-policies.settings') }}">@csrf @method('PUT')
    <div class="row g-3">
      <div class="col-md-3"><label class="form-label">MR Prefix</label><input name="mr_prefix" class="form-control" value="{{ $settings['mr_prefix'] }}"></div>
      <div class="col-md-3"><label class="form-label">Guest Prefix</label><input name="guest_prefix" class="form-control" value="{{ $settings['guest_prefix'] }}"></div>
      <div class="col-md-3"><label class="form-label">Visitor Pass Validity (hours)</label><input type="number" name="visitor_pass_validity_hours" class="form-control" value="{{ $settings['visitor_pass_validity_hours'] }}"></div>
      <div class="col-md-3 d-flex align-items-end gap-3">
        <label class="form-check"><input type="checkbox" class="form-check-input" name="patient_qr_enabled" value="1" @checked($settings['patient_qr_enabled']==='1')> Patient QR</label>
        <label class="form-check"><input type="checkbox" class="form-check-input" name="overstay_alert_enabled" value="1" @checked($settings['overstay_alert_enabled']==='1')> Overstay Alerts</label>
      </div>
    </div>
    <button class="btn btn-primary mt-3">Save Settings</button>
  </form>
</div>

<div class="stat-card mb-3">
  <h5>Add Ward Policy</h5>
  <form method="POST" action="{{ route('admin.visitor-policies.store') }}">@csrf
    <div class="row g-2">
      <div class="col-md-3"><input name="name" class="form-control" placeholder="Policy name" required></div>
      <div class="col-md-2">
        <select name="ward_type" class="form-select">
          <option value="">Global</option>
          @foreach(['General','ICU','Private','Emergency','Semi-Private'] as $t)
            <option value="{{ $t }}">{{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="ward_id" class="form-select">
          <option value="">Any ward</option>
          @foreach($wards as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-1"><input type="number" name="max_simultaneous_visitors" class="form-control" value="2" title="Max simultaneous" required></div>
      <div class="col-md-1"><input type="number" name="max_temporary_visitors" class="form-control" value="4" title="Max temporary" required></div>
      <div class="col-md-1"><input type="number" name="max_visit_duration_minutes" class="form-control" value="60" title="Duration mins" required></div>
      <div class="col-md-2"><button class="btn btn-outline-primary w-100">Add</button></div>
      <div class="col-md-2"><input name="day_start" class="form-control" value="09:00" placeholder="Day start"></div>
      <div class="col-md-2"><input name="day_end" class="form-control" value="13:00" placeholder="Day end"></div>
      <div class="col-md-2"><input name="night_start" class="form-control" value="17:00" placeholder="Night start"></div>
      <div class="col-md-2"><input name="night_end" class="form-control" value="20:00" placeholder="Night end"></div>
      <div class="col-md-2"><label class="form-check mt-2"><input type="checkbox" class="form-check-input" name="primary_attendant_allowed" value="1" checked> Primary attendant</label></div>
      <div class="col-md-2"><label class="form-check mt-2"><input type="checkbox" class="form-check-input" name="overstay_alerts_enabled" value="1" checked> Overstay alerts</label></div>
      <div class="col-md-2"><label class="form-check mt-2"><input type="checkbox" class="form-check-input" name="is_active" value="1" checked> Active</label></div>
    </div>
  </form>
</div>

<div class="stat-card">
  <h5>Configured Policies</h5>
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>Name</th><th>Scope</th><th>Limits</th><th>Hours</th><th></th></tr></thead>
      <tbody>
      @forelse($policies as $policy)
        <tr>
          <td>{{ $policy->name }} @if(!$policy->is_active)<span class="badge bg-secondary">Inactive</span>@endif</td>
          <td>{{ $policy->ward?->name ?: ($policy->ward_type ?: 'Global') }}</td>
          <td>Sim {{ $policy->max_simultaneous_visitors }} / Temp {{ $policy->max_temporary_visitors }} / {{ $policy->max_visit_duration_minutes }}m</td>
          <td class="small">
            Day {{ $policy->visiting_hours['day']['start'] ?? '—' }}-{{ $policy->visiting_hours['day']['end'] ?? '—' }}
            · Night {{ $policy->visiting_hours['night']['start'] ?? '—' }}-{{ $policy->visiting_hours['night']['end'] ?? '—' }}
          </td>
          <td class="text-end">
            <form method="POST" action="{{ route('admin.visitor-policies.destroy', $policy) }}" onsubmit="return confirm('Delete policy?')">@csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-muted">No policies yet. Add ward-wise rules above.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
