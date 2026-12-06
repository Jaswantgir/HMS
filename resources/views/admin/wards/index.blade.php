@extends('layouts.admin')
@section('title', 'Wards')
@section('content')
<div class="d-flex justify-content-between mb-3"><h5 class="mb-0">Wards</h5><a href="{{ route('admin.wards.create') }}" class="btn btn-primary">Add Ward</a></div>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>Name</th><th>Type</th><th>Dept</th><th>Beds</th><th></th></tr></thead><tbody>
@foreach($wards as $w)
<tr><td>{{ $w->name }}</td><td>{{ $w->ward_type }}</td><td>{{ $w->department?->name }}</td><td>{{ $w->beds_count }}</td>
<td><a href="{{ route('admin.wards.edit', $w) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.wards.destroy', $w) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@endforeach
</tbody></table>{{ $wards->links() }}</div>
@endsection