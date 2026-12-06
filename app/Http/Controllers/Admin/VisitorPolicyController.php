<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\VisitorPolicy;
use App\Models\VisitorPolicyException;
use App\Models\Admission;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisitorPolicyController extends Controller
{
    public function index()
    {
        $policies = VisitorPolicy::query()->with('ward')->orderBy('ward_type')->get();
        $wards = Ward::query()->orderBy('name')->get();
        $settings = [
            'visitor_pass_validity_hours' => SystemSetting::getValue('visitor_pass_validity_hours', '12'),
            'mr_prefix' => SystemSetting::getValue('mr_prefix', 'SHC'),
            'guest_prefix' => SystemSetting::getValue('guest_prefix', 'GST'),
            'patient_qr_enabled' => SystemSetting::getValue('patient_qr_enabled', '1'),
            'overstay_alert_enabled' => SystemSetting::getValue('overstay_alert_enabled', '1'),
        ];

        return view('admin.visitor-policies.index', compact('policies', 'wards', 'settings'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        VisitorPolicy::query()->create($data);

        return back()->with('success', 'Visitor policy created.');
    }

    public function update(Request $request, VisitorPolicy $visitorPolicy)
    {
        $visitorPolicy->update($this->validated($request));

        return back()->with('success', 'Visitor policy updated.');
    }

    public function destroy(VisitorPolicy $visitorPolicy)
    {
        $visitorPolicy->delete();

        return back()->with('success', 'Visitor policy deleted.');
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'visitor_pass_validity_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'mr_prefix' => ['required', 'string', 'max:10'],
            'guest_prefix' => ['required', 'string', 'max:10'],
            'patient_qr_enabled' => ['nullable', 'boolean'],
            'overstay_alert_enabled' => ['nullable', 'boolean'],
        ]);

        SystemSetting::setValue('visitor_pass_validity_hours', (string) $data['visitor_pass_validity_hours'], 'patient_lifecycle');
        SystemSetting::setValue('mr_prefix', $data['mr_prefix'], 'patient_lifecycle');
        SystemSetting::setValue('guest_prefix', $data['guest_prefix'], 'patient_lifecycle');
        SystemSetting::setValue('patient_qr_enabled', $request->boolean('patient_qr_enabled') ? '1' : '0', 'patient_lifecycle');
        SystemSetting::setValue('overstay_alert_enabled', $request->boolean('overstay_alert_enabled') ? '1' : '0', 'patient_lifecycle');

        return back()->with('success', 'Patient / visitor settings saved.');
    }

    public function storeException(Request $request)
    {
        $data = $request->validate([
            'admission_id' => ['nullable', 'exists:admissions,id'],
            'visitor_pass_id' => ['nullable', 'exists:visitor_passes,id'],
            'reason' => ['required', 'string', 'max:255'],
            'extra_visitors_allowed' => ['nullable', 'integer', 'min:0'],
            'extra_duration_minutes' => ['nullable', 'integer', 'min:0'],
            'bypass_hours' => ['nullable', 'boolean'],
            'valid_until' => ['nullable', 'date'],
        ]);

        VisitorPolicyException::query()->create([
            ...$data,
            'bypass_hours' => $request->boolean('bypass_hours'),
            'granted_by' => Auth::id(),
        ]);

        return back()->with('success', 'Policy exception granted.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'ward_type' => ['nullable', 'string', 'max:50'],
            'ward_id' => ['nullable', 'exists:wards,id'],
            'max_simultaneous_visitors' => ['required', 'integer', 'min:0'],
            'max_temporary_visitors' => ['required', 'integer', 'min:0'],
            'primary_attendant_allowed' => ['nullable', 'boolean'],
            'max_visit_duration_minutes' => ['required', 'integer', 'min:1'],
            'primary_attendant_duration_minutes' => ['nullable', 'integer', 'min:1'],
            'day_start' => ['nullable', 'string'],
            'day_end' => ['nullable', 'string'],
            'night_start' => ['nullable', 'string'],
            'night_end' => ['nullable', 'string'],
            'overstay_alerts_enabled' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'name' => $data['name'],
            'ward_type' => $data['ward_type'] ?: null,
            'ward_id' => $data['ward_id'] ?: null,
            'max_simultaneous_visitors' => $data['max_simultaneous_visitors'],
            'max_temporary_visitors' => $data['max_temporary_visitors'],
            'primary_attendant_allowed' => $request->boolean('primary_attendant_allowed'),
            'max_visit_duration_minutes' => $data['max_visit_duration_minutes'],
            'primary_attendant_duration_minutes' => $data['primary_attendant_duration_minutes'] ?? null,
            'visiting_hours' => [
                'day' => ['start' => $data['day_start'] ?? '09:00', 'end' => $data['day_end'] ?? '13:00'],
                'night' => ['start' => $data['night_start'] ?? '17:00', 'end' => $data['night_end'] ?? '20:00'],
            ],
            'overstay_alerts_enabled' => $request->boolean('overstay_alerts_enabled', true),
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}
