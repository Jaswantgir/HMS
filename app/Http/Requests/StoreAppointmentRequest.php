<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $fullName = trim((string) $this->input('full_name', ''));

        if ($fullName !== '') {
            $parts = preg_split('/\s+/', $fullName) ?: [];
            $first = array_shift($parts) ?: $fullName;
            $last = count($parts) ? implode(' ', $parts) : 'Patient';

            $this->merge([
                'first_name' => $first,
                'last_name' => $last,
            ]);
        }

        $age = $this->input('age');
        if ($age !== null && $age !== '' && ! $this->filled('date_of_birth')) {
            $years = max(0, min(120, (int) $age));
            $this->merge([
                'date_of_birth' => Carbon::today()->subYears($years)->format('Y-m-d'),
            ]);
        }

        if ($this->filled('appointment_type')) {
            $this->merge([
                'appointment_type' => Str::of((string) $this->input('appointment_type'))->trim()->toString(),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:200'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'department_id' => ['required', 'exists:departments,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'string'],
            'appointment_type' => ['required', 'in:In-Person,Online'],
            'reason' => ['required', 'string', 'max:2000'],
            'clinical_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'appointment_time.required' => 'Please select an available time slot.',
            'full_name.required' => 'Please enter the patient full name.',
            'department_id.required' => 'Please select a department.',
            'doctor_id.required' => 'Please select a doctor.',
        ];
    }
}
