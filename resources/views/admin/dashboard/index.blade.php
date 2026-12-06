@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
@foreach ([
  ['Total Patients', $totalPatients ?? 0, 'fa-hospital-user'],
  ["Today's Appts", $todayAppointments ?? 0, 'fa-calendar-day'],
  ['Checked In', $checkedIn ?? 0, 'fa-user-check'],
  ['Pending', $pending ?? 0, 'fa-hourglass-half'],
  ['Available Beds', $availableBeds ?? 0, 'fa-bed'],
  ['Occupied Beds', $occupiedBeds ?? 0, 'fa-bed-pulse'],
  ['Emergency Req', $emergencyRequests ?? 0, 'fa-truck-medical'],
  ['Incoming Amb.', $incomingAmbulances ?? 0, 'fa-ambulance'],
  ['Available Drs', $availableDoctors ?? 0, 'fa-user-doctor'],
] as [$label, $value, $icon])
  <div class="col-6 col-md-4 col-xl-3">
    <div class="stat-card">
      <div class="label"><i class="fa-solid {{ $icon }} me-1"></i> {{ $label }}</div>
      <div class="value">{{ $value }}</div>
    </div>
  </div>
@endforeach
</div>
<div class="row g-3">
  <div class="col-lg-7">
    <div class="stat-card">
      <h5 class="mb-3">Today's Appointments</h5>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <thead><tr><th>#</th><th>Patient</th><th>Doctor</th><th>Time</th><th>Status</th></tr></thead>
          <tbody>
          @forelse ($todaysList ?? [] as $a)
            <tr>
              <td><a href="{{ route('admin.appointments.show', $a) }}">{{ $a->appointment_number }}</a></td>
              <td>{{ $a->patient?->full_name }}</td>
              <td>{{ $a->doctor?->user?->name }}</td>
              <td>{{ substr((string) $a->appointment_time, 0, 5) }}</td>
              <td><span class="badge text-bg-primary">{{ $a->status }}</span></td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-muted">No appointments today.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="stat-card">
      <h5 class="mb-3">Recent Activity</h5>
      <ul class="list-group list-group-flush">
        @forelse ($recentActivity ?? [] as $log)
          <li class="list-group-item px-0">
            <div class="fw-semibold small">{{ $log->action }}</div>
            <div class="small text-muted">{{ $log->description }} · {{ $log->created_at?->diffForHumans() }}</div>
          </li>
        @empty
          <li class="list-group-item px-0 text-muted">No activity yet.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection