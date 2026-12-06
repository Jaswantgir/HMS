@extends('layouts.admin')
@section('title', 'Blood Stock')
@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <h5 class="mb-0">Blood Stock</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.blood-requests.index') }}" class="btn btn-outline-primary btn-sm">Requests</a>
        <a href="{{ route('admin.blood-donations.index') }}" class="btn btn-outline-primary btn-sm">Donations</a>
        <a href="{{ route('admin.blood-stock.create') }}" class="btn btn-primary btn-sm">Add Group</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="stat-card p-3"><div class="small text-muted">Groups</div><div class="fs-4 fw-bold">{{ $summary['total_groups'] }}</div></div></div>
    <div class="col-md-4"><div class="stat-card p-3"><div class="small text-muted">Available units</div><div class="fs-4 fw-bold text-success">{{ $summary['available_units'] }}</div></div></div>
    <div class="col-md-4"><div class="stat-card p-3"><div class="small text-muted">Out of stock</div><div class="fs-4 fw-bold text-danger">{{ $summary['unavailable_groups'] }}</div></div></div>
</div>

<div class="stat-card mb-3">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Group</th><th>Units</th><th>Status</th><th>Low threshold</th><th>Updated</th><th></th></tr></thead>
            <tbody>
            @forelse ($stocks as $stock)
                <tr>
                    <td><strong>{{ $stock->blood_group }}</strong></td>
                    <td>{{ $stock->units_available }}</td>
                    <td>{{ $stock->availabilityLabel() }}</td>
                    <td>{{ $stock->low_stock_threshold }}</td>
                    <td>{{ $stock->last_updated_at?->format('d M Y H:i') ?: '—' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.blood-stock.edit', $stock) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.blood-stock.destroy', $stock) }}" class="d-inline" onsubmit="return confirm('Delete this stock record?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">No stock records.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="stat-card">
    <h6 class="p-3 pb-0 mb-0">Transaction history</h6>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>When</th><th>Group</th><th>Type</th><th>Delta</th><th>Before → After</th><th>By</th><th>Notes</th></tr></thead>
            <tbody>
            @forelse ($transactions as $tx)
                <tr>
                    <td>{{ $tx->created_at?->format('d M Y H:i') }}</td>
                    <td>{{ $tx->blood_group }}</td>
                    <td class="text-capitalize">{{ $tx->type }}</td>
                    <td>{{ $tx->units_delta > 0 ? '+'.$tx->units_delta : $tx->units_delta }}</td>
                    <td>{{ $tx->units_before }} → {{ $tx->units_after }}</td>
                    <td>{{ $tx->createdBy?->name ?: '—' }}</td>
                    <td class="small">{{ $tx->notes }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-muted">No transactions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $transactions->links() }}</div>
</div>
@endsection
