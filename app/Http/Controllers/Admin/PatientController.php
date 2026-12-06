<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\GeneratesQrCode;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PatientDuplicateCandidate;
use App\Services\PatientConversionService;
use App\Services\PatientIdentityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    use GeneratesQrCode;

    public function index(Request $request)
    {
        $patients = Patient::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('mr_number', 'like', $term)
                        ->orWhere('guest_reference', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('cnic', 'like', $term);
                });
            })
            ->when($request->filled('type'), function ($q) use ($request) {
                if ($request->string('type') === 'guest') {
                    $q->where('is_guest', true);
                } elseif ($request->string('type') === 'registered') {
                    $q->where('is_guest', false);
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.patients.index', compact('patients'));
    }

    public function create()
    {
        $patient = null;

        return view('admin.patients.create', compact('patient'));
    }

    public function store(Request $request, PatientIdentityService $identity)
    {
        $data = $this->validated($request);
        $duplicates = $identity->findDuplicates($data['phone'], $data['cnic'] ?? null);

        if ($duplicates->isNotEmpty() && ! $request->boolean('force_create')) {
            return back()
                ->withInput()
                ->with('duplicate_warning', $duplicates)
                ->with('error', 'Possible duplicate patients found. Review matches or confirm force create.');
        }

        $patient = $identity->createRegisteredPatient($data);
        $identity->recordDuplicateCandidates($patient);

        return redirect()->route('admin.patients.show', $patient)->with('success', 'Patient registered with MR '.$patient->mr_number);
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments.doctor.user',
            'admissions.ward',
            'admissions.bed',
            'medicalReports',
            'consultations.doctor.user',
            'consultations.prescriptions.items',
            'vitalSigns' => fn ($q) => $q->latest()->limit(20),
            'opdVisits' => fn ($q) => $q->latest()->limit(10),
            'duplicateCandidates.matchedPatient',
        ]);

        $qrDataUrl = $patient->qr_token ? $this->qrImageDataUrl($patient->qr_token, 180) : null;

        return view('admin.patients.show', compact('patient', 'qrDataUrl'));
    }

    public function edit(Patient $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient, PatientIdentityService $identity)
    {
        $patient->update($this->validated($request));
        $identity->ensurePatientQr($patient);
        $identity->recordDuplicateCandidates($patient->fresh());

        return redirect()->route('admin.patients.show', $patient)->with('success', 'Patient updated.');
    }

    public function convertForm(Patient $patient)
    {
        if (! $patient->is_guest) {
            return redirect()->route('admin.patients.show', $patient)->with('error', 'Patient is already registered.');
        }

        $matches = app(PatientIdentityService::class)->findDuplicates($patient->phone, $patient->cnic, null, $patient->id);

        return view('admin.patients.convert', compact('patient', 'matches'));
    }

    public function convert(Request $request, Patient $patient, PatientConversionService $conversion, PatientIdentityService $identity)
    {
        if (! $patient->is_guest) {
            return back()->with('error', 'Patient is already registered.');
        }

        $data = $this->validated($request, converting: true);
        $mode = $request->validate([
            'mode' => ['required', 'in:new,link'],
            'link_patient_id' => ['nullable', 'required_if:mode,link', 'exists:patients,id'],
        ]);

        if ($mode['mode'] === 'link') {
            $existing = Patient::query()->findOrFail($mode['link_patient_id']);
            $result = $conversion->linkToExisting($patient, $existing, $data, Auth::id());

            return redirect()->route('admin.patients.show', $result)
                ->with('success', 'Guest history linked to MR '.$result->mr_number);
        }

        $result = $conversion->convertInPlace($patient, $data, Auth::id());
        $identity->recordDuplicateCandidates($result);

        return redirect()->route('admin.patients.show', $result)
            ->with('success', 'Patient registered. Permanent MR: '.$result->mr_number);
    }

    public function resolveDuplicate(Request $request, PatientDuplicateCandidate $duplicate, PatientConversionService $conversion)
    {
        $data = $request->validate([
            'action' => ['required', 'in:dismiss,link'],
        ]);

        if ($data['action'] === 'dismiss') {
            $duplicate->update([
                'status' => PatientDuplicateCandidate::STATUS_DISMISSED,
                'resolved_by' => Auth::id(),
                'resolved_at' => now(),
            ]);

            return back()->with('success', 'Duplicate dismissed.');
        }

        $source = $duplicate->patient;
        $target = $duplicate->matchedPatient;

        if ($source->is_guest && ! $target->is_guest) {
            $result = $conversion->linkToExisting($source, $target, [], Auth::id());

            return redirect()->route('admin.patients.show', $result)->with('success', 'Records linked.');
        }

        if ($target->is_guest && ! $source->is_guest) {
            $result = $conversion->linkToExisting($target, $source, [], Auth::id());

            return redirect()->route('admin.patients.show', $result)->with('success', 'Records linked.');
        }

        $duplicate->update([
            'status' => PatientDuplicateCandidate::STATUS_DISMISSED,
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
        ]);

        return back()->with('error', 'Linking requires one guest and one registered patient.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, bool $converting = false): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'father_husband_name' => ['nullable', 'string', 'max:150'],
            'date_of_birth' => ['required', 'date'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'cnic' => ['nullable', 'string', 'max:20'],
            'address' => [$converting ? 'nullable' : 'nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'blood_group' => ['nullable', 'string', 'max:5'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'allergies' => ['nullable', 'string'],
            'medical_history' => ['nullable', 'string'],
            'force_create' => ['nullable', 'boolean'],
        ]);
    }
}
