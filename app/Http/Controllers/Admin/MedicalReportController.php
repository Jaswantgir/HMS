<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\MedicalReport;
use App\Models\Patient;
use App\Services\NumberGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalReportController extends Controller
{
    public function index()
    {
        $reports = MedicalReport::query()
            ->with(['patient', 'doctor.user'])
            ->orderByDesc('report_date')
            ->paginate(20);

        return view('admin.medical-reports.index', compact('reports'));
    }

    public function create()
    {
        $patients = Patient::query()->orderBy('first_name')->get();
        $doctors = Doctor::query()->with('user')->get();
        $report = null;

        return view('admin.medical-reports.create', compact('patients', 'doctors', 'report'));
    }

    public function store(Request $request, NumberGenerator $numbers)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'appointment_id' => ['nullable', 'exists:appointments,id'],
            'title' => ['required', 'string', 'max:200'],
            'report_type' => ['required', 'string', 'max:50'],
            'summary' => ['nullable', 'string'],
            'report_date' => ['required', 'date'],
            'file_path' => ['nullable', 'string', 'max:255'],
        ]);

        MedicalReport::query()->create([
            ...$data,
            'report_number' => $numbers->generateReportNumber(),
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->route('admin.medical-reports.index')->with('success', 'Medical report created.');
    }

    public function show(MedicalReport $medicalReport)
    {
        $medicalReport->load(['patient', 'doctor.user', 'uploadedBy']);

        return view('admin.medical-reports.show', ['report' => $medicalReport]);
    }

    public function edit(MedicalReport $medicalReport)
    {
        $patients = Patient::query()->orderBy('first_name')->get();
        $doctors = Doctor::query()->with('user')->get();

        return view('admin.medical-reports.edit', [
            'report' => $medicalReport,
            'patients' => $patients,
            'doctors' => $doctors,
        ]);
    }

    public function update(Request $request, MedicalReport $medicalReport)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'appointment_id' => ['nullable', 'exists:appointments,id'],
            'title' => ['required', 'string', 'max:200'],
            'report_type' => ['required', 'string', 'max:50'],
            'summary' => ['nullable', 'string'],
            'report_date' => ['required', 'date'],
            'file_path' => ['nullable', 'string', 'max:255'],
        ]);

        $medicalReport->update($data);

        return redirect()->route('admin.medical-reports.index')->with('success', 'Medical report updated.');
    }

    public function destroy(MedicalReport $medicalReport)
    {
        $medicalReport->delete();

        return redirect()->route('admin.medical-reports.index')->with('success', 'Medical report deleted.');
    }
}
