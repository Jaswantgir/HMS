<?php

namespace Database\Seeders;

use App\Models\BloodStock;
use Illuminate\Database\Seeder;

class BloodBankSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'A+' => 12,
            'A-' => 4,
            'B+' => 9,
            'B-' => 2,
            'AB+' => 5,
            'AB-' => 1,
            'O+' => 15,
            'O-' => 0,
        ];

        foreach (BloodStock::GROUPS as $group) {
            BloodStock::query()->updateOrCreate(
                ['blood_group' => $group],
                [
                    'units_available' => $defaults[$group] ?? 0,
                    'low_stock_threshold' => 3,
                    'last_updated_at' => now(),
                    'is_active' => true,
                    'notes' => 'Initial blood bank inventory',
                ]
            );
        }
    }
}
