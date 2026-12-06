@extends('layouts.admin')
@section('title', 'Contact Messages')
@section('content')
<ul class="nav nav-tabs mb-3">
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.services') }}">Services</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.testimonials') }}">Testimonials</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.settings') }}">Settings</a></li>
<li class="nav-item"><a class="nav-link active" href="{{ route('admin.website.messages') }}">Messages</a></li>
</ul>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>From</th><th>Subject</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($messages as $m)
<tr><td>{{ $m->name }}<div class="small text-muted">{{ $m->email }}</div></td><td>{{ $m->subject }}<div class="small">{{ \Illuminate\Support\Str::limit($m->message,80) }}</div></td><td>{{ $m->status }}</td>
<td>@if($m->status==='new')<form method="POST" action="{{ route('admin.website.messages.read', $m) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Mark Read</button></form>@endif</td></tr>
@endforeach
</tbody></table>{{ $messages->links() }}</div>
@endsection