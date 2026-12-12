<?php

namespace Tests\Feature;

use App\Models\AmbulanceBooking;
use App\Models\Appointment;
use App\Models\BloodDonation;
use App\Models\BloodRequest;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use App\Support\PhoneNumber;
use App\Support\SecureAccessToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class PublicPortalSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected Department $department;

    protected Doctor $doctor;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('guest-appointment-lookup:127.0.0.1');

        $this->department = Department::query()->create([
            'name' => 'Cardiology',
            'code' => 'CARD',
            'description' => 'Heart care',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $doctorUser = User::factory()->create([
            'role' => User::ROLE_DOCTOR,
            'is_active' => true,
        ]);

        $this->doctor = Doctor::query()->create([
            'user_id' => $doctorUser->id,
            'department_id' => $this->department->id,
            'specialization' => 'Cardiology',
            'qualification' => 'FCPS',
            'consultation_fee' => 2000,
            'is_available' => true,
        ]);
    }

    public function test_logged_out_users_cannot_access_confirmation_with_numeric_id(): void
    {
        $appointment = $this->makeAppointment();

        $this->get('/appointments/confirmation/'.$appointment->id)
            ->assertNotFound();
    }

    public function test_logged_out_users_cannot_access_confirmation_with_appointment_number(): void
    {
        $appointment = $this->makeAppointment();

        $this->get('/appointments/confirmation/'.$appointment->appointment_number)
            ->assertNotFound();
    }

    public function test_logged_out_users_cannot_download_pdf_with_predictable_id(): void
    {
        $appointment = $this->makeAppointment();

        $this->get('/appointments/confirmation/'.$appointment->id.'/download')
            ->assertNotFound();

        $this->get('/appointments/confirmation/'.$appointment->appointment_number.'/download')
            ->assertNotFound();
    }

    public function test_invalid_or_missing_tokens_are_rejected(): void
    {
        $this->makeAppointment();

        $this->get('/appointments/confirmation/'.str_repeat('a', 64))
            ->assertNotFound();

        $this->get('/appointments/confirmation/not-a-token')
            ->assertNotFound();

        $this->get('/appointments/confirmation/'.str_repeat('b', 64).'/download')
            ->assertNotFound();
    }

    public function test_valid_token_only_accesses_its_associated_record(): void
    {
        $first = $this->makeAppointment(['appointment_number' => 'APP-SEC-001']);
        $second = $this->makeAppointment(['appointment_number' => 'APP-SEC-002']);

        $this->get(route('appointments.confirmation', ['accessToken' => $first->guest_access_token]))
            ->assertOk()
            ->assertSee('APP-SEC-001')
            ->assertDontSee('APP-SEC-002');

        $this->get(route('appointments.confirmation', ['accessToken' => $second->guest_access_token]))
            ->assertOk()
            ->assertSee('APP-SEC-002')
            ->assertDontSee('APP-SEC-001');
    }

    public function test_valid_token_can_download_pdf(): void
    {
        $appointment = $this->makeAppointment();

        $this->get(route('appointments.confirmation.download', [
            'accessToken' => $appointment->guest_access_token,
        ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_authenticated_patient_cannot_access_another_patients_confirmation(): void
    {
        $owner = $this->makeRegisteredPatient('owner@example.com', '03001112233');
        $intruder = $this->makeRegisteredPatient('intruder@example.com', '03004445566');

        $appointment = $this->makeAppointment([
            'patient_id' => $owner->id,
            'is_guest_booking' => false,
        ]);

        $this->actingAs($intruder->user)
            ->get(route('appointments.confirmation', ['accessToken' => $appointment->guest_access_token]))
            ->assertNotFound();

        $this->actingAs($intruder->user)
            ->get(route('appointments.confirmation.download', ['accessToken' => $appointment->guest_access_token]))
            ->assertNotFound();
    }

    public function test_authenticated_owner_can_access_own_confirmation_with_token(): void
    {
        $owner = $this->makeRegisteredPatient('owner2@example.com', '03007778899');
        $appointment = $this->makeAppointment([
            'patient_id' => $owner->id,
            'is_guest_booking' => false,
        ]);

        $this->actingAs($owner->user)
            ->get(route('appointments.confirmation', ['accessToken' => $appointment->guest_access_token]))
            ->assertOk()
            ->assertSee($appointment->appointment_number);
    }

    public function test_ambulance_and_blood_confirmations_reject_numeric_ids(): void
    {
        $ambulance = AmbulanceBooking::query()->create([
            'booking_number' => 'AMB-SEC-001',
            'guest_access_token' => SecureAccessToken::generate(),
            'patient_name' => 'Test Patient',
            'patient_age' => 40,
            'gender' => 'Male',
            'contact_number' => '03001234567',
            'emergency_contact' => '03007654321',
            'pickup_address' => 'Pickup',
            'destination_address' => 'Hospital',
            'emergency_type' => 'Trauma',
            'required_ambulance_type' => 'Basic',
            'booking_at' => now()->addHour(),
            'booker_name' => 'Booker',
            'booker_relationship' => 'Self',
            'status' => AmbulanceBooking::STATUS_PENDING,
        ]);

        $request = BloodRequest::query()->create([
            'request_number' => 'BR-SEC-001',
            'guest_access_token' => SecureAccessToken::generate(),
            'patient_name' => 'Blood Patient',
            'patient_age' => 30,
            'gender' => 'Female',
            'blood_group' => 'A+',
            'units_required' => 1,
            'hospital_ward' => 'Ward 1',
            'doctor_name' => 'Dr Test',
            'patient_contact' => '03001234567',
            'attendant_name' => 'Attendant',
            'attendant_contact' => '03007654321',
            'required_date' => now()->toDateString(),
            'urgency' => 'normal',
            'status' => BloodRequest::STATUS_PENDING,
        ]);

        $donation = BloodDonation::query()->create([
            'registration_number' => 'BD-SEC-001',
            'guest_access_token' => SecureAccessToken::generate(),
            'donor_name' => 'Donor',
            'age' => 28,
            'gender' => 'Male',
            'blood_group' => 'O+',
            'contact_number' => '03001234567',
            'address' => 'Lahore',
            'previous_donation' => false,
            'preferred_donation_date' => now()->addDay()->toDateString(),
            'status' => BloodDonation::STATUS_REGISTERED,
        ]);

        $this->get('/services/ambulance/booking/'.$ambulance->id)->assertNotFound();
        $this->get('/services/blood-bank/request/'.$request->id)->assertNotFound();
        $this->get('/services/blood-bank/donation/'.$donation->id)->assertNotFound();

        $this->get(route('services.ambulance.confirmation', ['accessToken' => $ambulance->guest_access_token]))
            ->assertOk()
            ->assertSee('AMB-SEC-001');

        $this->get(route('services.blood-bank.request.confirmation', ['accessToken' => $request->guest_access_token]))
            ->assertOk()
            ->assertSee('BR-SEC-001');

        $this->get(route('services.blood-bank.donation.confirmation', ['accessToken' => $donation->guest_access_token]))
            ->assertOk()
            ->assertSee('BD-SEC-001');
    }

    public function test_one_digit_mobile_cannot_retrieve_appointment(): void
    {
        $appointment = $this->makeAppointment([
            'phone' => '03005557788',
        ]);

        $this->from(route('appointments.lookup'))
            ->post(route('appointments.lookup.submit'), [
                'lookup_type' => 'number_mobile',
                'appointment_number' => $appointment->appointment_number,
                'mobile' => '8',
            ])
            ->assertSessionHasErrors('mobile')
            ->assertSessionMissing('error');
    }

    public function test_partial_phone_matches_are_rejected(): void
    {
        $appointment = $this->makeAppointment([
            'phone' => '03005557788',
        ]);

        $this->from(route('appointments.lookup'))
            ->post(route('appointments.lookup.submit'), [
                'lookup_type' => 'number_mobile',
                'appointment_number' => $appointment->appointment_number,
                'mobile' => '5557788',
            ])
            ->assertSessionHasErrors('mobile');

        $this->from(route('appointments.lookup'))
            ->post(route('appointments.lookup.submit'), [
                'lookup_type' => 'number_mobile',
                'appointment_number' => $appointment->appointment_number,
                'mobile' => '03005557700',
            ])
            ->assertSessionHas('error', 'We could not find a booking with those details.')
            ->assertDontSee($appointment->appointment_number);
    }

    public function test_exact_normalized_phone_matching_works(): void
    {
        $appointment = $this->makeAppointment([
            'phone' => '+92 300 5557788',
        ]);

        $this->post(route('appointments.lookup.submit'), [
            'lookup_type' => 'number_mobile',
            'appointment_number' => $appointment->appointment_number,
            'mobile' => '03005557788',
        ])
            ->assertOk()
            ->assertSee($appointment->appointment_number)
            ->assertSee(route('appointments.confirmation', ['accessToken' => $appointment->guest_access_token], false));
    }

    public function test_guest_token_lookup_is_preferred_and_works(): void
    {
        $appointment = $this->makeAppointment();

        $this->post(route('appointments.lookup.submit'), [
            'lookup_type' => 'guest_token',
            'guest_access_token' => $appointment->guest_access_token,
        ])
            ->assertOk()
            ->assertSee($appointment->appointment_number);
    }

    public function test_repeated_lookup_attempts_are_rate_limited(): void
    {
        $appointment = $this->makeAppointment([
            'phone' => '03005557788',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('appointments.lookup.submit'), [
                'lookup_type' => 'number_mobile',
                'appointment_number' => $appointment->appointment_number,
                'mobile' => '03009999999',
            ])->assertStatus(302);
        }

        $this->post(route('appointments.lookup.submit'), [
            'lookup_type' => 'number_mobile',
            'appointment_number' => $appointment->appointment_number,
            'mobile' => '03009999999',
        ])->assertStatus(429);
    }

    public function test_phone_number_normalization_helpers(): void
    {
        $this->assertSame('3005557788', PhoneNumber::normalize('+92 300 5557788'));
        $this->assertSame('3005557788', PhoneNumber::normalize('03005557788'));
        $this->assertSame('3005557788', PhoneNumber::normalize('923005557788'));
        $this->assertNull(PhoneNumber::normalize('8'));
        $this->assertNull(PhoneNumber::normalize('5557788'));
        $this->assertTrue(PhoneNumber::matches('+92 300 5557788', '03005557788'));
        $this->assertFalse(PhoneNumber::matches('+92 300 5557788', '03005557700'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function makeAppointment(array $overrides = []): Appointment
    {
        $phone = $overrides['phone'] ?? '03001234567';
        unset($overrides['phone']);

        if (! empty($overrides['patient_id'])) {
            $patientId = $overrides['patient_id'];
            unset($overrides['patient_id']);
        } else {
            $patient = Patient::query()->create([
                'mr_number' => 'SHC-TEST-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                'first_name' => 'Guest',
                'last_name' => 'Patient',
                'date_of_birth' => '1990-01-01',
                'gender' => 'Male',
                'phone' => $phone,
                'city' => 'Lahore',
                'is_guest' => true,
            ]);
            $patientId = $patient->id;
        }

        return Appointment::query()->create(array_merge([
            'appointment_number' => 'APP-TEST-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
            'qr_token' => SecureAccessToken::generate(),
            'guest_access_token' => SecureAccessToken::generate(),
            'patient_id' => $patientId,
            'doctor_id' => $this->doctor->id,
            'department_id' => $this->department->id,
            'appointment_date' => now()->addDay()->toDateString(),
            'appointment_time' => '10:00:00',
            'appointment_type' => 'OPD Consultation',
            'status' => Appointment::STATUS_CONFIRMED,
            'is_guest_booking' => true,
            'reason' => 'Security test',
        ], $overrides));
    }

    protected function makeRegisteredPatient(string $email, string $phone): Patient
    {
        $user = User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_PATIENT,
            'phone' => $phone,
            'is_active' => true,
        ]);

        return Patient::query()->create([
            'user_id' => $user->id,
            'mr_number' => 'SHC-REG-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
            'first_name' => 'Reg',
            'last_name' => 'Patient',
            'date_of_birth' => '1988-05-05',
            'gender' => 'Female',
            'phone' => $phone,
            'email' => $email,
            'city' => 'Lahore',
            'is_guest' => false,
        ]);
    }
}
