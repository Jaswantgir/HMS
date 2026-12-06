@extends('layouts.admin')
@section('title', 'Notifications')
@section('content')
<form method="POST" action="{{ route('admin.notifications.read-all') }}" class="mb-3">@csrf @method('PATCH')
<button class="btn btn-outline-primary btn-sm">Mark all read</button>
</form>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>Title</th><th>Type</th><th>Read</th><th></th></tr></thead><tbody>
@foreach($notifications as $n)
<tr><td>{{ $n->title }}<div class="small text-muted">{{ $n->body }}</div></td><td>{{ $n->type }}</td><td>{{ $n->is_read?'Yes':'No' }}</td>
<td>@unless($n->is_read)<form method="POST" action="{{ route('admin.notifications.read', $n) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Mark read</button></form>@endunless</td></tr>
@endforeach
</tbody></table>{{ $notifications->links() }}</div>
@endsection