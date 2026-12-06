@extends('layouts.admin')
@section('title', 'Website Services')
@section('content')
<ul class="nav nav-tabs mb-3">
<li class="nav-item"><a class="nav-link active" href="{{ route('admin.website.services') }}">Services</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.testimonials') }}">Testimonials</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.settings') }}">Settings</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('admin.website.messages') }}">Messages</a></li>
</ul>
<div class="stat-card mb-3">
<h5>Add Service</h5>
<form method="POST" action="{{ route('admin.website.services.store') }}" class="row g-2">@csrf
<div class="col-md-4"><input name="name" class="form-control" placeholder="Name" required></div>
<div class="col-md-3"><input name="icon" class="form-control" placeholder="fa-hospital"></div>
<div class="col-md-3"><input type="number" name="sort_order" class="form-control" value="0"></div>
<div class="col-md-2 form-check mt-2"><input type="checkbox" name="is_featured" value="1" class="form-check-input" id="feat"><label for="feat" class="form-check-label">Featured</label></div>
<div class="col-12"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>
<div class="col-12"><button class="btn btn-primary btn-sm">Add</button></div>
</form>
</div>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>Name</th><th>Featured</th><th>Active</th><th></th></tr></thead><tbody>
@foreach($services as $s)
<tr><td>{{ $s->name }}</td><td>{{ $s->is_featured?'Yes':'No' }}</td><td>{{ $s->is_active?'Yes':'No' }}</td>
<td><form method="POST" action="{{ route('admin.website.services.destroy', $s) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@endforeach
</tbody></table></div>
@endsection