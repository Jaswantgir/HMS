<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\GeneratesQrCode;
use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Ward;
use App\Services\AdmissionService;
use App\Services\BedAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdmissionController extends Controller
{
    use GeneratesQrCode;

    public function index(Request $request)
    {
        $admissions = Admission::query()
            ->with(['patient', 'ward', 'bed', 'doctor.user'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('admission_number', 'like', $term)
                        ->orWhereHas('patient', function ($p) use ($term) {
                            $p->where('first_name', 'like', $term)
                                ->orWhere('last_name', 'like', $term)
                                ->orWhere('mr_number', 'like', $term);
                        });
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('admission_status', $request->string('status')), fn ($q) => $q->whereIn('admission_status', [Admission::STATUS_ADMITTED, Admission::STATUS_TRANSFERRED]))
            ->latest('admission_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.admissions.index', compact('admissions'));
    }

    public function create(Request $request)
    {
        $patient = $request->filled('patient_id')
            ? Patient::query()->find($request->integer('patient_id'))
            : null;

        return view('admin.admissions.create', [
            'patient' => $patient,
            'patients' => Patient::query()->latest()->limit(100)->get(),
            'doctors' => Doctor::query()->with('user')->get(),
            'departments' => Department::query()->orderBy('name')->get(),
            'wards' => Ward::query()->with(['beds' => fn ($q) => $q->where('status', Bed::STATUS_AVAILABLE)])->get(),
        ]);
    }

    public function store(Request $request, AdmissionService $admissions)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'ward_id' => ['required', 'exists:wards,id'],
            'bed_id' => ['required', 'exists:beds,id'],
            'admission_reason' => ['required', 'string'],
            'admission_date' => ['nullable', 'date'],
        ]);

        $patient = Patient::query()->findOrFail($data['patient_id']);

        // Emergency / ward admission must not be blocked by guest status
        $admission = $admissions->admit($patient, $data, Auth::id());

        return redirect()->route('admin.admissions.show', $admission)
            ->with('success', 'Patient admitted.'.($patient->is_guest ? ' Guest registration can be completed anytime.' : ''));
    }

    public function show(Admission $admission)
    {
        $admission->load([
            'patient',
            'doctor.user',
            'department',
            'ward',
            'bed',
            'attendants',
            'visitorPasses.sessions',
        ]);

        $primary = $admission->primaryAttendant();
        $attendantQr = $primary?->qr_token ? $this->qrImageDataUrl($primary->qr_token, 160) : null;

        return view('admin.admissions.show', compact('admission', 'primary', 'attendantQr'));
    }

    public function storeAttendant(Request $request, Admission $admission, AdmissionService $admissions)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'relationship' => ['nullable', 'string', 'max:100'],
            'cnic' => ['nullable', 'string', 'max:20'],
        ]);

        $admissions->registerPrimaryAttendant($admission, $data, Auth::id());

        return back()->with('success', 'Primary attendant registered with QR pass.');
    }

    public function discharge(Request $request, Admission $admission, AdmissionService $admissions)
    {
        $data = $request->validate([
            'discharge_summary' => ['nullable', 'string'],
        ]);

        $admissions->discharge($admission, $data['discharge_summary'] ?? null);

        return redirect()->route('admin.admissions.show', $admission)->with('success', 'Patient discharged.');
    }

    public function transfer(Request $request, Admission $admission, BedAvailabilityService $beds)
    {
        $data = $request->validate([
            'bed_id' => ['required', 'exists:beds,id'],
        ]);

        $bed = Bed::query()->findOrFail($data['bed_id']);
        $beds->transferBed($admission, $bed);

        return back()->with('success', 'Patient transferred.');
    }
}
