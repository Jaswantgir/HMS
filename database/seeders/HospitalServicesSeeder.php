<?php

namespace Database\Seeders;

use App\Models\HospitalService;
use Illuminate\Database\Seeder;

class HospitalServicesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ServiceCatalog::services() as $row) {
            HospitalService::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'name' => $row['name'],
                    'description' => $row['description'],
                    'icon' => $row['icon'],
                    'details' => $row['details'],
                    'page_type' => $row['page_type'],
                    'is_featured' => $row['is_featured'],
                    'is_active' => true,
                    'sort_order' => $row['sort_order'],
                ]
            );
        }
    }
}
