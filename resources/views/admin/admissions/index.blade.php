@extends('layouts.admin')
@section('title', 'Admissions')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <form class="d-flex gap-2" method="GET">
    <input name="q" class="form-control" placeholder="MR / name / admission #" value="{{ request('q') }}">
    <select name="status" class="form-select">
      <option value="">Active</option>
      @foreach(['Admitted','Transferred','Discharged'] as $s)
        <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
      @endforeach
    </select>
    <button class="btn btn-outline-primary">Search</button>
  </form>
  <a href="{{ route('admin.admissions.create') }}" class="btn btn-primary">New Admission</a>
</div>
<div class="stat-card">
  <div class="table-responsive">
    <table class="table mb-0 align-middle">
      <thead><tr><th>Admission</th><th>Patient</th><th>Ward / Bed</th><th>Status</th><th></th></tr></thead>
      <tbody>
      @forelse($admissions as $a)
        <tr>
          <td>{{ $a->admission_number }}<div class="small text-muted">{{ $a->admission_date?->format('d M Y H:i') }}</div></td>
          <td>{{ $a->patient?->full_name }}<div class="small text-muted">{{ $a->patient?->mr_number }} @if($a->patient?->is_guest)<span class="badge bg-warning text-dark">Guest</span>@endif</div></td>
          <td>{{ $a->ward?->name }} / {{ $a->bed?->bed_number }}</td>
          <td>{{ $a->admission_status }}</td>
          <td class="text-end"><a href="{{ route('admin.admissions.show', $a) }}" class="btn btn-sm btn-outline-primary">Open</a></td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-muted">No admissions found.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $admissions->links() }}</div>
</div>
@endsection
