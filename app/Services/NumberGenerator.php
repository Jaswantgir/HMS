<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\AmbulanceBooking;
use App\Models\AmbulancePrearrival;
use App\Models\Appointment;
use App\Models\BloodDonation;
use App\Models\BloodRequest;
use App\Models\EmergencyCase;
use App\Models\EmergencyRequest;
use App\Models\MedicalReport;
use App\Models\OpdVisit;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class NumberGenerator
{
    public function generateMrNumber(): string
    {
        return $this->nextSequential(
            prefix: 'SHC-'.now()->format('Y').'-',
            model: Patient::class,
            column: 'mr_number',
            pad: 5
        );
    }

    public function generateGuestReference(): string
    {
        return $this->nextSequential(
            prefix: 'GST-'.now()->format('Y').'-',
            model: Patient::class,
            column: 'mr_number',
            pad: 5
        );
    }

    public function generateVisitorPassNumber(): string
    {
        return $this->nextSequential(
            prefix: 'VIS-'.now()->format('Ymd').'-',
            model: \App\Models\VisitorPass::class,
            column: 'pass_number',
            pad: 3
        );
    }

    public function generateAttendantPassNumber(): string
    {
        return $this->nextSequential(
            prefix: 'ATT-'.now()->format('Ymd').'-',
            model: \App\Models\PatientAttendant::class,
            column: 'pass_number',
            pad: 3
        );
    }

    public function generateAppointmentNumber(): string
    {
        return $this->nextSequential(
            prefix: 'APP-'.now()->format('Y').'-',
            model: Appointment::class,
            column: 'appointment_number',
            pad: 3
        );
    }

    public function generateAdmissionNumber(): string
    {
        return $this->nextSequential(
            prefix: 'ADM-'.now()->format('Y').'-',
            model: Admission::class,
            column: 'admission_number',
            pad: 4
        );
    }

    public function generateCaseNumber(): string
    {
        return $this->nextSequential(
            prefix: 'EMG-'.now()->format('Y').'-',
            model: EmergencyCase::class,
            column: 'case_number',
            pad: 4
        );
    }

    public function generateEmergencyRequestNumber(): string
    {
        return $this->nextSequential(
            prefix: 'ERQ-'.now()->format('Y').'-',
            model: EmergencyRequest::class,
            column: 'request_number',
            pad: 4
        );
    }

    public function generateAmbulanceReference(): string
    {
        return $this->nextSequential(
            prefix: 'AMB-'.now()->format('Y').'-',
            model: AmbulancePrearrival::class,
            column: 'reference_number',
            pad: 4
        );
    }

    public function generateAmbulanceBookingNumber(): string
    {
        return $this->nextSequential(
            prefix: 'ABK-'.now()->format('Y').'-',
            model: AmbulanceBooking::class,
            column: 'booking_number',
            pad: 4
        );
    }

    public function generateBloodRequestNumber(): string
    {
        return $this->nextSequential(
            prefix: 'BLR-'.now()->format('Y').'-',
            model: BloodRequest::class,
            column: 'request_number',
            pad: 4
        );
    }

    public function generateBloodDonationNumber(): string
    {
        return $this->nextSequential(
            prefix: 'BLD-'.now()->format('Y').'-',
            model: BloodDonation::class,
            column: 'registration_number',
            pad: 4
        );
    }

    public function generateReportNumber(): string
    {
        return $this->nextSequential(
            prefix: 'RPT-'.now()->format('Y').'-',
            model: MedicalReport::class,
            column: 'report_number',
            pad: 4
        );
    }

    public function generateOpdToken(): string
    {
        $date = now()->format('Ymd');
        $prefix = "OPD-{$date}-";

        return $this->nextSequential(
            prefix: $prefix,
            model: OpdVisit::class,
            column: 'token_number',
            pad: 3
        );
    }

    public function generateToken(int $length = 32): string
    {
        return Str::random($length);
    }

    /**
     * @param  class-string<Model>  $model
     */
    protected function nextSequential(string $prefix, string $model, string $column, int $pad = 4): string
    {
        $query = $model::query()->where($column, 'like', $prefix.'%');

        if (in_array(SoftDeletes::class, class_uses_recursive($model), true)) {
            $query->withTrashed();
        }

        $latest = $query->orderByDesc($column)->value($column);

        $next = 1;

        if ($latest && preg_match('/(\d+)$/', $latest, $matches)) {
            $next = ((int) $matches[1]) + 1;
        }

        return $prefix.str_pad((string) $next, $pad, '0', STR_PAD_LEFT);
    }
}
