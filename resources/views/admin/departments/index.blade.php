@extends('layouts.admin')
@section('title', 'Departments')
@section('content')
<div class="d-flex justify-content-between mb-3"><h5 class="mb-0">Departments</h5><a href="{{ route('admin.departments.create') }}" class="btn btn-primary">Add</a></div>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>Name</th><th>Code</th><th>Doctors</th><th>Active</th><th></th></tr></thead><tbody>
@foreach($departments as $d)
<tr><td>{{ $d->name }}</td><td>{{ $d->code }}</td><td>{{ $d->doctors_count }}</td><td>{{ $d->is_active?'Yes':'No' }}</td>
<td class="text-end"><a href="{{ route('admin.departments.edit', $d) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form method="POST" action="{{ route('admin.departments.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@endforeach
</tbody></table>{{ $departments->links() }}</div>
@endsection