<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Bed;
use App\Models\HospitalService;
use App\Models\ServiceRequest;
use App\Models\Ward;
use App\Services\BedAvailabilityService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function show(string $slug, BedAvailabilityService $beds)
    {
        $service = HospitalService::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        if ($service->isBeds()) {
            try {
                $beds->syncHospitalAvailabilityFromBeds();
            } catch (\Throwable) {
                // ignore sync failures for public page
            }

            $wards = Ward::query()
                ->with(['beds' => fn ($q) => $q->orderBy('bed_number')])
                ->orderBy('name')
                ->get()
                ->map(function (Ward $ward) {
                    $total = $ward->beds->count();
                    $available = $ward->beds->where('status', 'Available')->count();
                    $occupied = $ward->beds->where('status', 'Occupied')->count();
                    $reserved = $ward->beds->where('status', 'Reserved')->count();
                    $maintenance = $ward->beds->where('status', 'Maintenance')->count();

                    if ($total === 0 || $available === 0) {
                        $status = 'full';
                    } elseif (($available / max($total, 1)) <= 0.35) {
                        $status = 'limited';
                    } else {
                        $status = 'available';
                    }

                    return [
                        'ward' => $ward,
                        'total' => $total,
                        'available' => $available,
                        'occupied' => $occupied,
                        'reserved' => $reserved,
                        'maintenance' => $maintenance,
                        'status' => $status,
                    ];
                });

            $totals = [
                'total' => $wards->sum('total'),
                'available' => $wards->sum('available'),
                'occupied' => $wards->sum('occupied'),
            ];

            return view('public.services.beds', compact('service', 'wards', 'totals'));
        }

        if ($service->isLaboratory()) {
            $tests = $service->details['tests'] ?? [];

            return view('public.services.laboratory', compact('service', 'tests'));
        }

        if ($service->isAmbulance()) {
            return app(AmbulanceServiceController::class)->show();
        }

        if ($service->isBloodBank()) {
            return app(BloodBankController::class)->show();
        }

        return view('public.services.show', compact('service'));
    }

    public function storeRequest(Request $request, string $slug)
    {
        $service = HospitalService::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $isLab = $service->isLaboratory();
        $isBeds = $service->isBeds();

        $data = $request->validate([
            'patient_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'age' => ['nullable', 'integer', 'min:1', 'max:120'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'preferred_time' => ['nullable', 'string', 'max:50'],
            'test_name' => [$isLab ? 'required' : 'nullable', 'string', 'max:150'],
            'ward_preference' => [$isBeds ? 'nullable' : 'nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        ServiceRequest::query()->create([
            ...$data,
            'hospital_service_id' => $service->id,
            'request_type' => $isLab ? 'lab_test' : ($isBeds ? 'bed_inquiry' : 'inquiry'),
            'status' => ServiceRequest::STATUS_NEW,
        ]);

        $msg = $isLab
            ? 'Your laboratory test booking request has been received. Our lab desk will confirm shortly.'
            : ($isBeds
                ? 'Your bed/room inquiry has been submitted. Admissions will contact you soon.'
                : 'Your service inquiry has been received. Our team will respond shortly.');

        return back()->with('success', $msg);
    }
}
