<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AmbulanceFleetController extends Controller
{
    public function index(Request $request)
    {
        $ambulances = Ambulance::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'total' => Ambulance::query()->where('is_active', true)->count(),
            'available' => Ambulance::query()->where('is_active', true)->where('status', Ambulance::STATUS_AVAILABLE)->count(),
            'booked' => Ambulance::query()->where('is_active', true)->where('status', Ambulance::STATUS_BOOKED)->count(),
            'unavailable' => Ambulance::query()->where('is_active', true)->where('status', Ambulance::STATUS_UNAVAILABLE)->count(),
        ];

        return view('admin.ambulance-fleet.index', compact('ambulances', 'summary'));
    }

    public function create()
    {
        $ambulance = new Ambulance([
            'status' => Ambulance::STATUS_AVAILABLE,
            'is_active' => true,
        ]);

        return view('admin.ambulance-fleet.form', [
            'ambulance' => $ambulance,
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        Ambulance::query()->create([
            'code' => $data['code'],
            'name' => $data['name'],
            'type' => $data['type'],
            'status' => $data['status'],
            'location' => $data['location'] ?? null,
            'vehicle_number' => $data['vehicle_number'] ?? null,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'equipment' => $this->parseEquipment($request->input('equipment_text')),
            'is_active' => $request->boolean('is_active', true),
            'image_path' => $this->storeImage($request) ?? 'images/ambulances/default.jpg',
        ]);

        return redirect()->route('admin.ambulance-fleet.index')->with('success', 'Ambulance unit added to fleet.');
    }

    public function edit(Ambulance $ambulance)
    {
        return view('admin.ambulance-fleet.form', [
            'ambulance' => $ambulance,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Ambulance $ambulance)
    {
        $data = $this->validated($request, $ambulance);

        $payload = [
            'code' => $data['code'],
            'name' => $data['name'],
            'type' => $data['type'],
            'status' => $data['status'],
            'location' => $data['location'] ?? null,
            'vehicle_number' => $data['vehicle_number'] ?? null,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'equipment' => $this->parseEquipment($request->input('equipment_text')),
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($image = $this->storeImage($request)) {
            $payload['image_path'] = $image;
        }

        $ambulance->update($payload);

        return redirect()->route('admin.ambulance-fleet.index')->with('success', 'Ambulance unit updated.');
    }

    public function updateStatus(Request $request, Ambulance $ambulance)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Ambulance::statuses())],
        ]);

        $ambulance->update(['status' => $data['status']]);

        return back()->with('success', 'Ambulance availability updated.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?Ambulance $ambulance = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('ambulances', 'code')->ignore($ambulance?->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(Ambulance::statuses())],
            'location' => ['nullable', 'string', 'max:200'],
            'vehicle_number' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'max:4096'],
            'equipment_text' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * @return list<string>
     */
    protected function parseEquipment(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return collect(preg_split('/[\n,]+/', $text) ?: [])
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    protected function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('ambulances', 'public');
    }
}
