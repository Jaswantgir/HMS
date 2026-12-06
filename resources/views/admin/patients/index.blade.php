@extends('layouts.admin')
@section('title', 'Patients')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
  <form class="d-flex gap-2 flex-wrap" method="GET">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search MR / name / phone / CNIC">
    <select name="type" class="form-select" style="max-width:160px">
      <option value="">All types</option>
      <option value="registered" @selected(request('type')==='registered')>Registered</option>
      <option value="guest" @selected(request('type')==='guest')>Guest</option>
    </select>
    <button class="btn btn-outline-primary">Search</button>
  </form>
  <a href="{{ route('admin.patients.create') }}" class="btn btn-primary">Add Patient</a>
</div>
<div class="stat-card">
<table class="table align-middle mb-0">
<thead><tr><th>MR #</th><th>Name</th><th>Phone</th><th>Type</th><th></th></tr></thead>
<tbody>
@forelse($patients as $p)
<tr>
  <td>{{ $p->mr_number }}</td>
  <td>{{ $p->full_name }}</td>
  <td>{{ $p->phone }}</td>
  <td>@if($p->is_guest)<span class="badge bg-warning text-dark">Guest</span>@else<span class="badge bg-success">Registered</span>@endif</td>
  <td class="text-end"><a href="{{ route('admin.patients.show', $p) }}" class="btn btn-sm btn-outline-primary">View</a>
  <a href="{{ route('admin.patients.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
</tr>
@empty
<tr><td colspan="5" class="text-muted">No patients found.</td></tr>
@endforelse
</tbody>
</table>
<div class="mt-3">{{ $patients->links() }}</div>
</div>
@endsection
