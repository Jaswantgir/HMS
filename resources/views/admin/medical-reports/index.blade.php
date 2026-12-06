@extends('layouts.admin')
@section('title', 'Medical Reports')
@section('content')
<div class="d-flex justify-content-between mb-3"><h5 class="mb-0">Medical Reports</h5><a href="{{ route('admin.medical-reports.create') }}" class="btn btn-primary">Add Report</a></div>
<div class="stat-card"><table class="table mb-0"><thead><tr><th>#</th><th>Title</th><th>Patient</th><th>Date</th><th></th></tr></thead><tbody>
@foreach($reports as $r)
<tr><td>{{ $r->report_number }}</td><td>{{ $r->title }}</td><td>{{ $r->patient?->full_name }}</td><td>{{ $r->report_date?->format('d M Y') }}</td>
<td><a href="{{ route('admin.medical-reports.show', $r) }}" class="btn btn-sm btn-outline-primary">View</a>
<a href="{{ route('admin.medical-reports.edit', $r) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td></tr>
@endforeach
</tbody></table>{{ $reports->links() }}</div>
@endsection