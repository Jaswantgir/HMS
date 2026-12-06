@extends('layouts.admin')
@section('title', 'Prescriptions')
@section('content')
<div class="stat-card"><table class="table mb-0"><thead><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th></th></tr></thead><tbody>
@forelse($prescriptions as $p)
<tr><td>#{{ $p->id }}</td><td>{{ $p->patient?->full_name }}</td><td>{{ $p->doctor?->user?->name }}</td><td>{{ $p->created_at?->format('d M Y') }}</td>
<td><a href="{{ route('admin.prescriptions.show', $p) }}" class="btn btn-sm btn-outline-primary">View</a></td></tr>
@empty
<tr><td colspan="5" class="text-muted">No prescriptions yet.</td></tr>
@endforelse
</tbody></table>{{ $prescriptions->links() }}</div>
@endsection