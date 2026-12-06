<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\OpdVisit;
use App\Services\OpdWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpdController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $doctorId = $request->integer('doctor_id') ?: null;

        if ($user?->isDoctor() && $user->doctor) {
            $doctorId = $user->doctor->id;
        }

        $visits = OpdVisit::query()
            ->with(['patient', 'doctor.user', 'department', 'appointment', 'consultation'])
            ->when($doctorId, fn ($q) => $q->where('doctor_id', $doctorId))
            ->when($request->filled('status'), fn ($q) => $q->where('queue_status', $request->string('status')))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('visit_date', $request->date('date')), fn ($q) => $q->whereDate('visit_date', now()->toDateString()))
            ->orderByDesc('priority')
            ->orderBy('created_at')
            ->paginate(20)
            ->withQueryString();

        $doctors = Doctor::query()->with('user')->orderBy('id')->get();

        return view('admin.opd.index', compact('visits', 'doctors', 'doctorId'));
    }

    public function show(OpdVisit $opdVisit)
    {
        $opd = $opdVisit;
        $opd->load([
            'patient.consultations' => fn ($q) => $q->latest()->limit(10),
            'patient.medicalReports',
            'patient.vitalSigns' => fn ($q) => $q->latest()->limit(10),
            'doctor.user',
            'department',
            'appointment',
            'consultation.prescriptions.items',
            'consultation.vitalSigns',
        ]);

        return view('admin.opd.show', compact('opd'));
    }

    public function start(OpdVisit $opdVisit, OpdWorkflowService $opdWorkflow)
    {
        $opdWorkflow->startConsultation($opdVisit);

        return redirect()->route('admin.opd.consult', $opdVisit)->with('success', 'Consultation started.');
    }

    public function consultForm(OpdVisit $opdVisit)
    {
        $opd = $opdVisit;
        $opd->load([
            'patient.consultations' => fn ($q) => $q->where('status', 'completed')->latest()->limit(5),
            'doctor.user',
            'consultation.prescriptions.items',
            'consultation.vitalSigns',
        ]);

        $consultation = $opd->consultation;
        $vitals = $consultation?->vitalSigns?->first();
        $prescription = $consultation?->prescriptions?->first();

        return view('admin.opd.consult', compact('opd', 'consultation', 'vitals', 'prescription'));
    }

    public function saveConsult(Request $request, OpdVisit $opdVisit, OpdWorkflowService $opdWorkflow)
    {
        $opd = $opdVisit;

        $data = $request->validate([
            'chief_complaint' => ['nullable', 'string'],
            'symptoms' => ['nullable', 'string'],
            'examination_notes' => ['nullable', 'string'],
            'diagnosis' => ['nullable', 'string'],
            'treatment_plan' => ['nullable', 'string'],
            'clinical_notes' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'date'],
            'prescription_instructions' => ['nullable', 'string'],
            'complete' => ['nullable', 'boolean'],
            'blood_pressure' => ['nullable', 'string', 'max:20'],
            'temperature' => ['nullable', 'numeric'],
            'pulse' => ['nullable', 'integer'],
            'weight' => ['nullable', 'numeric'],
            'medicines' => ['nullable', 'array'],
            'medicines.*.medicine_name' => ['nullable', 'string', 'max:150'],
            'medicines.*.dosage' => ['nullable', 'string', 'max:50'],
            'medicines.*.frequency' => ['nullable', 'string', 'max:50'],
            'medicines.*.duration' => ['nullable', 'string', 'max:50'],
            'medicines.*.instructions' => ['nullable', 'string'],
        ]);

        $opdWorkflow->saveConsultation(
            $opd,
            $data,
            $data['medicines'] ?? [],
            [
                'blood_pressure' => $data['blood_pressure'] ?? null,
                'temperature' => $data['temperature'] ?? null,
                'pulse' => $data['pulse'] ?? null,
                'weight' => $data['weight'] ?? null,
            ],
            Auth::id(),
            $request->boolean('complete')
        );

        $msg = $request->boolean('complete') ? 'Consultation completed.' : 'Consultation saved.';

        return redirect()->route('admin.opd.show', $opd)->with('success', $msg);
    }
}
