<?php

namespace Database\Seeders;

use App\Models\Ambulance;
use App\Models\AmbulanceBooking;
use App\Services\NumberGenerator;
use Illuminate\Database\Seeder;

class AmbulanceFleetSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            [
                'code' => 'AMB-BLS-01',
                'name' => 'ShifaCore Rapid Response 1',
                'type' => Ambulance::TYPE_BLS,
                'status' => Ambulance::STATUS_AVAILABLE,
                'location' => 'Emergency Bay A — Gulberg III',
                'image_path' => 'images/ambulances/ambulance-bls.jpg',
                'vehicle_number' => 'LEB-4421',
                'description' => 'Basic life support unit for urgent transfers and first-response stabilization.',
                'equipment' => ['Oxygen cylinder', 'AED', 'Stretcher', 'First-aid kit', 'Spine board', 'Suction unit'],
                'sort_order' => 1,
            ],
            [
                'code' => 'AMB-ALS-01',
                'name' => 'Advanced Care Unit 1',
                'type' => Ambulance::TYPE_ALS,
                'status' => Ambulance::STATUS_AVAILABLE,
                'location' => 'Emergency Bay B — Gulberg III',
                'image_path' => 'images/ambulances/ambulance-als.jpg',
                'vehicle_number' => 'LEB-5580',
                'description' => 'Advanced life support ambulance staffed for cardiac and trauma emergencies.',
                'equipment' => ['Cardiac monitor', 'Defibrillator', 'IV infusion pumps', 'Advanced airway kit', 'Oxygen', 'Emergency drugs'],
                'sort_order' => 2,
            ],
            [
                'code' => 'AMB-ICU-01',
                'name' => 'Critical Care ICU Ambulance',
                'type' => Ambulance::TYPE_ICU,
                'status' => Ambulance::STATUS_AVAILABLE,
                'location' => 'Critical Care Dock',
                'image_path' => 'images/ambulances/ambulance-icu.jpg',
                'vehicle_number' => 'LEB-9012',
                'description' => 'ICU-capable ambulance for ventilated and critically ill patient transfers.',
                'equipment' => ['Transport ventilator', 'Multi-parameter monitor', 'Syringe pumps', 'Portable suction', 'Oxygen bank', 'Critical care stretchers'],
                'sort_order' => 3,
            ],
            [
                'code' => 'AMB-NEO-01',
                'name' => 'Neonatal Transfer Unit',
                'type' => Ambulance::TYPE_NEONATAL,
                'status' => Ambulance::STATUS_AVAILABLE,
                'location' => 'Maternity / NICU Bay',
                'image_path' => 'images/ambulances/ambulance-neonatal.jpg',
                'vehicle_number' => 'LEB-2204',
                'description' => 'Specialized neonatal transport ambulance with incubator support.',
                'equipment' => ['Transport incubator', 'Neonatal ventilator support', 'Pulse oximetry', 'Warming system', 'Neonatal resuscitation kit'],
                'sort_order' => 4,
            ],
            [
                'code' => 'AMB-PT-01',
                'name' => 'Patient Transport Van',
                'type' => Ambulance::TYPE_PATIENT_TRANSPORT,
                'status' => Ambulance::STATUS_UNAVAILABLE,
                'location' => 'Fleet Workshop',
                'image_path' => 'images/ambulances/ambulance-transport.jpg',
                'vehicle_number' => 'LEB-1177',
                'description' => 'Non-emergency patient transport for scheduled inter-facility transfers.',
                'equipment' => ['Wheelchair access', 'Stretcher', 'Basic first aid', 'Oxygen (portable)'],
                'sort_order' => 5,
            ],
            [
                'code' => 'AMB-BLS-02',
                'name' => 'ShifaCore Rapid Response 2',
                'type' => Ambulance::TYPE_BLS,
                'status' => Ambulance::STATUS_BOOKED,
                'location' => 'On assignment — Lahore',
                'image_path' => 'images/ambulances/ambulance-bls.jpg',
                'vehicle_number' => 'LEB-4433',
                'description' => 'Second BLS unit covering city pickup and hospital transfer routes.',
                'equipment' => ['Oxygen cylinder', 'AED', 'Stretcher', 'Trauma kit', 'Spine board'],
                'sort_order' => 6,
            ],
        ];

        foreach ($units as $unit) {
            Ambulance::query()->updateOrCreate(
                ['code' => $unit['code']],
                [...$unit, 'is_active' => true]
            );
        }

        $bookedUnit = Ambulance::query()->where('code', 'AMB-BLS-02')->first();
        if ($bookedUnit && ! AmbulanceBooking::query()->where('ambulance_id', $bookedUnit->id)->whereIn('status', ['pending', 'confirmed', 'dispatched'])->exists()) {
            AmbulanceBooking::query()->create([
                'booking_number' => app(NumberGenerator::class)->generateAmbulanceBookingNumber(),
                'ambulance_id' => $bookedUnit->id,
                'patient_name' => 'Sample Transfer Patient',
                'patient_age' => 54,
                'gender' => 'Male',
                'contact_number' => '+92 300 1112233',
                'emergency_contact' => '+92 300 4455667',
                'pickup_address' => 'Model Town Park Gate, Lahore',
                'destination_address' => 'ShifaCore Hospital, Gulberg III, Lahore',
                'emergency_type' => 'Inter-facility Transfer',
                'required_ambulance_type' => Ambulance::TYPE_BLS,
                'booking_at' => now()->addHour(),
                'medical_information' => 'Stable patient transfer for imaging follow-up.',
                'booker_name' => 'Duty Nurse',
                'booker_relationship' => 'Hospital Staff',
                'status' => AmbulanceBooking::STATUS_CONFIRMED,
            ]);
        }
    }
}
