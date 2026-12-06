<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Ward;
use Illuminate\Http\Request;

class WardController extends Controller
{
    public function index()
    {
        $wards = Ward::query()->with('department')->withCount('beds')->orderBy('name')->paginate(20);

        return view('admin.wards.index', compact('wards'));
    }

    public function create()
    {
        $departments = Department::query()->orderBy('name')->get();
        $ward = null;

        return view('admin.wards.create', compact('departments', 'ward'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'ward_type' => ['required', 'string', 'max:50'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'total_beds' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        Ward::query()->create($data);

        return redirect()->route('admin.wards.index')->with('success', 'Ward created.');
    }

    public function edit(Ward $ward)
    {
        $departments = Department::query()->orderBy('name')->get();

        return view('admin.wards.edit', compact('ward', 'departments'));
    }

    public function update(Request $request, Ward $ward)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'ward_type' => ['required', 'string', 'max:50'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'total_beds' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $ward->update($data);

        return redirect()->route('admin.wards.index')->with('success', 'Ward updated.');
    }

    public function destroy(Ward $ward)
    {
        $ward->delete();

        return redirect()->route('admin.wards.index')->with('success', 'Ward deleted.');
    }
}
