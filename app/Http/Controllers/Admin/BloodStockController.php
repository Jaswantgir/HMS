<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodStock;
use App\Models\BloodTransaction;
use App\Services\BloodBankService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BloodStockController extends Controller
{
    public function index()
    {
        $stocks = BloodStock::query()
            ->get()
            ->sortBy(fn (BloodStock $s) => array_search($s->blood_group, BloodStock::GROUPS, true))
            ->values();

        $transactions = BloodTransaction::query()
            ->with('createdBy')
            ->latest()
            ->paginate(15);

        $summary = [
            'total_groups' => $stocks->count(),
            'available_units' => $stocks->sum('units_available'),
            'unavailable_groups' => $stocks->where('units_available', 0)->count(),
        ];

        return view('admin.blood-bank.stock', compact('stocks', 'transactions', 'summary'));
    }

    public function create()
    {
        return view('admin.blood-bank.stock-form', [
            'stock' => new BloodStock(['low_stock_threshold' => 3, 'is_active' => true]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'blood_group' => ['required', Rule::in(BloodStock::GROUPS), 'unique:blood_stocks,blood_group'],
            'units_available' => ['required', 'integer', 'min:0', 'max:10000'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        BloodStock::query()->create([
            ...$data,
            'is_active' => $request->boolean('is_active', true),
            'last_updated_at' => now(),
        ]);

        return redirect()->route('admin.blood-stock.index')->with('success', 'Blood stock record created.');
    }

    public function edit(BloodStock $bloodStock)
    {
        return view('admin.blood-bank.stock-form', [
            'stock' => $bloodStock,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, BloodStock $bloodStock, BloodBankService $service)
    {
        $data = $request->validate([
            'units_available' => ['required', 'integer', 'min:0', 'max:10000'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service->setStockUnits(
            $bloodStock,
            (int) $data['units_available'],
            Auth::id(),
            'Admin inventory update'
        );

        $bloodStock->update([
            'low_stock_threshold' => $data['low_stock_threshold'],
            'notes' => $data['notes'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.blood-stock.index')->with('success', 'Blood stock updated.');
    }

    public function destroy(BloodStock $bloodStock)
    {
        $bloodStock->delete();

        return redirect()->route('admin.blood-stock.index')->with('success', 'Blood stock record deleted.');
    }
}
