@extends('layouts.admin')
@section('title', 'Doctors')
@section('content')
<div class="d-flex justify-content-between mb-3"><h5 class="mb-0">Doctors</h5><a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">Add Doctor</a></div>
<div class="stat-card"><table class="table mb-0 align-middle"><thead><tr><th>Name</th><th>Dept</th><th>Specialty</th><th>Fee</th><th>Available</th><th></th></tr></thead><tbody>
@foreach($doctors as $d)
<tr>
<td>{{ $d->user?->name }}</td><td>{{ $d->department?->name }}</td><td>{{ $d->specialization }}</td>
<td>PKR {{ number_format((float)$d->consultation_fee,0) }}</td>
<td>{{ $d->is_available ? 'Yes' : 'No' }}</td>
<td class="text-end">
<form method="POST" action="{{ route('admin.doctors.toggle', $d) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">Toggle</button></form>
<a href="{{ route('admin.doctors.edit', $d) }}" class="btn btn-sm btn-outline-primary">Edit</a>
</td></tr>
@endforeach
</tbody></table>{{ $doctors->links() }}</div>
@endsection