@extends('layouts.admin')
@section('title', 'Testimonials')
@section('content')
<ul class="nav nav-tabs mb-3">
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.services') }}">Services</a></li>
<li class="nav-item"><a class="nav-link active" href="{{ route('admin.website.testimonials') }}">Testimonials</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.settings') }}">Settings</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.messages') }}">Messages</a></li>
</ul>
<div class="stat-card mb-3">
<form method="POST" action="{{ route('admin.website.testimonials.store') }}" class="row g-2">@csrf
<div class="col-md-4"><input name="patient_name" class="form-control" placeholder="Name" required></div>
<div class="col-md-4"><input name="location" class="form-control" placeholder="Location"></div>
<div class="col-md-2"><input type="number" min="1" max="5" name="rating" class="form-control" value="5" required></div>
<div class="col-12"><textarea name="content" class="form-control" required placeholder="Message"></textarea></div>
<div class="col-12"><button class="btn btn-primary btn-sm">Add</button></div>
</form>
</div>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>Name</th><th>Rating</th><th>Content</th><th></th></tr></thead><tbody>
@foreach($testimonials as $t)
<tr><td>{{ $t->patient_name }}</td><td>{{ $t->rating }}</td><td>{{ \Illuminate\Support\Str::limit($t->content,80) }}</td>
<td><form method="POST" action="{{ route('admin.website.testimonials.destroy', $t) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@endforeach
</tbody></table></div>
@endsection