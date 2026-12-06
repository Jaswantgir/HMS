@extends('layouts.admin')
@section('title', 'Users')
@section('content')
<div class="d-flex justify-content-between mb-3"><h5 class="mb-0">Users</h5><a href="{{ route('admin.users.create') }}" class="btn btn-primary">Add User</a></div>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th></th></tr></thead><tbody>
@foreach($users as $u)
<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td><td>{{ $u->is_active?'Yes':'No' }}</td>
<td><a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Delete user?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@endforeach
</tbody></table>{{ $users->links() }}</div>
@endsection