<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Concerns\GeneratesQrCode;
use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\MedicalReport;
use App\Models\Prescription;
use App\Models\VitalSign;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    use GeneratesQrCode;

    public function index()
    {
        $patient = Auth::user()->patient;
        abort_unless($patient, 404);

        if (! $patient->qr_token) {
            app(\App\Services\PatientIdentityService::class)->ensurePatientQr($patient);
            $patient->refresh();
        }

        $reports = MedicalReport::query()
            ->with('doctor.user')
            ->where('patient_id', $patient->id)
            ->orderByDesc('report_date')
            ->get();

        $prescriptions = Prescription::query()
            ->with(['doctor.user', 'items'])
            ->where('patient_id', $patient->id)
            ->latest()
            ->get();

        $consultations = Consultation::query()
            ->with('doctor.user')
            ->where('patient_id', $patient->id)
            ->where('status', Consultation::STATUS_COMPLETED)
            ->latest()
            ->get();

        $admissions = Admission::query()
            ->with(['ward', 'bed'])
            ->where('patient_id', $patient->id)
            ->latest('admission_date')
            ->get();

        $vitals = VitalSign::query()
            ->where('patient_id', $patient->id)
            ->latest()
            ->limit(20)
            ->get();

        $history = Appointment::query()
            ->with(['doctor.user', 'department'])
            ->where('patient_id', $patient->id)
            ->orderByDesc('appointment_date')
            ->take(20)
            ->get();

        $qrDataUrl = $this->qrImageDataUrl($patient->qr_token, 160);

        return view('patient.records.index', compact(
            'patient', 'reports', 'prescriptions', 'consultations', 'admissions', 'vitals', 'history', 'qrDataUrl'
        ));
    }
}
