@extends('layouts.admin')
@section('title', 'Prescription')
@section('content')
<div class="stat-card">
<h4>Prescription #{{ $prescription->id }}</h4>
<p>{{ $prescription->patient?->full_name }} · Dr. {{ $prescription->doctor?->user?->name }}</p>
<ul>
@forelse($prescription->items as $item)
<li>{{ $item->medicine_name ?? $item->drug_name ?? 'Item' }} — {{ $item->dosage ?? '' }} {{ $item->frequency ?? '' }}</li>
@empty
<li class="text-muted">No items.</li>
@endforelse
</ul>
</div>
@endsection