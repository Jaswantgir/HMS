<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use App\Models\Bed;
use App\Models\BloodStock;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\EmergencyRequest;
use App\Models\HospitalAvailability;
use App\Models\SystemSetting;
use App\Models\Ward;
use App\Services\BedAvailabilityService;
use App\Services\NumberGenerator;
use Illuminate\Http\Request;

class EmergencyController extends Controller
{
    public function index(BedAvailabilityService $beds)
    {
        try {
            $beds->syncHospitalAvailabilityFromBeds();
        } catch (\Throwable) {
            // ignore sync failures on public page
        }

        $emergencyPhone = SystemSetting::getValue('hospital_emergency_phone', '+92 42 111 911 911');
        $hospitalPhone = SystemSetting::getValue('hospital_phone', '+92 42 111 744 322');
        $hospitalAddress = SystemSetting::getValue('hospital_address', '45 Shifa Avenue, Gulberg III, Lahore, Pakistan');

        $ambulances = Ambulance::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $ambulanceSummary = [
            'total' => $ambulances->count(),
            'available' => $ambulances->where('status', Ambulance::STATUS_AVAILABLE)->count(),
            'unavailable' => $ambulances->where('status', '!=', Ambulance::STATUS_AVAILABLE)->count(),
            'units' => $ambulances->take(4),
        ];

        $wards = Ward::query()->with('beds')->orderBy('name')->get();
        $bedCategories = [];
        foreach (['Emergency', 'ICU', 'General', 'Private'] as $type) {
            $typed = $wards->where('ward_type', $type);
            $allBeds = $typed->flatMap->beds;
            $bedCategories[$type] = [
                'available' => $allBeds->where('status', Bed::STATUS_AVAILABLE)->count(),
                'occupied' => $allBeds->where('status', Bed::STATUS_OCCUPIED)->count(),
                'total' => $allBeds->count(),
            ];
        }

        $emergencyBedsAvailable = $bedCategories['Emergency']['available']
            + $bedCategories['ICU']['available'];

        $bloodStocks = BloodStock::query()
            ->active()
            ->get()
            ->sortBy(fn (BloodStock $s) => array_search($s->blood_group, BloodStock::GROUPS, true))
            ->values();

        $bloodSummary = [
            'stocks' => $bloodStocks,
            'available_units' => $bloodStocks->sum('units_available'),
            'available_groups' => $bloodStocks->filter(fn (BloodStock $s) => $s->units_available > 0)->count(),
            'unavailable_groups' => $bloodStocks->filter(fn (BloodStock $s) => $s->units_available <= 0)->count(),
        ];

        $today = now()->format('l');
        $emergencyDoctors = Doctor::query()
            ->with(['user', 'department', 'schedules'])
            ->where('is_available', true)
            ->whereHas('schedules', fn ($q) => $q->where('day_of_week', $today))
            ->orderBy('experience_years', 'desc')
            ->take(6)
            ->get();

        if ($emergencyDoctors->count() < 4) {
            $extra = Doctor::query()
                ->with(['user', 'department', 'schedules'])
                ->where('is_available', true)
                ->whereNotIn('id', $emergencyDoctors->pluck('id'))
                ->inRandomOrder()
                ->take(6 - $emergencyDoctors->count())
                ->get();
            $emergencyDoctors = $emergencyDoctors->concat($extra)->values();
        }

        $stats = [
            'emergency_beds' => $emergencyBedsAvailable,
            'ambulances' => $ambulanceSummary['available'],
            'doctors' => Doctor::query()
                ->where('is_available', true)
                ->whereHas('schedules', fn ($q) => $q->where('day_of_week', $today))
                ->count(),
            'blood_units' => (int) $bloodSummary['available_units'],
        ];

        return view('public.emergency', compact(
            'emergencyPhone',
            'hospitalPhone',
            'hospitalAddress',
            'ambulanceSummary',
            'bedCategories',
            'bloodSummary',
            'emergencyDoctors',
            'stats',
            'today'
        ));
    }

    public function availability(BedAvailabilityService $beds)
    {
        try {
            $beds->syncHospitalAvailabilityFromBeds();
        } catch (\Throwable) {
            // ignore
        }

        $availability = HospitalAvailability::query()->orderBy('label')->get();

        return view('public.emergency-availability', compact('availability'));
    }

    public function createRequest()
    {
        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('public.emergency-request', compact('departments'));
    }

    public function storeRequest(Request $request, NumberGenerator $numbers)
    {
        $data = $request->validate([
            'patient_name' => ['required', 'string', 'max:150'],
            'contact_number' => ['required', 'string', 'max:30'],
            'emergency_type' => ['required', 'string', 'max:100'],
            'patient_condition' => ['required', 'string', 'max:5000'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'required_facility' => ['nullable', 'string', 'max:100'],
            'required_service' => ['nullable', 'string', 'max:100'],
            'current_location' => ['nullable', 'string', 'max:255'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);

        $requiredFacility = $data['required_facility']
            ?? ($data['required_service'] ?? null);

        $emergency = EmergencyRequest::query()->create([
            'patient_name' => $data['patient_name'],
            'contact_number' => $data['contact_number'],
            'emergency_type' => $data['emergency_type'],
            'patient_condition' => $data['patient_condition'],
            'department_id' => $data['department_id'] ?? null,
            'required_facility' => $requiredFacility,
            'current_location' => $data['current_location'] ?? null,
            'estimated_arrival' => $data['estimated_arrival'] ?? null,
            'request_number' => $numbers->generateEmergencyRequestNumber(),
            'status' => EmergencyRequest::STATUS_NEW,
        ]);

        return redirect()
            ->route('emergency.index')
            ->with('success', 'Emergency assistance request '.$emergency->request_number.' received. Status is Pending until hospital staff reviews and accepts it.');
    }
}
