<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Deep Home Cleaning',
                'slug' => 'deep-home-cleaning',
                'category' => 'Cleaning',
                'duration_minutes' => 180,
                'base_price' => 1999.00,
                'description' => 'Thorough kitchen, bath, floor, baseboard, and interior surface cleaning for residences.',
                'is_active' => true,
            ],
            [
                'name' => 'Office & Studio Sanitization',
                'slug' => 'office-studio-sanitization',
                'category' => 'Cleaning',
                'duration_minutes' => 150,
                'base_price' => 3499.00,
                'description' => 'After-hours commercial desk, conference room, restroom, and high-touch disinfection.',
                'is_active' => true,
            ],
            [
                'name' => 'Move-In / Move-Out Cleaning',
                'slug' => 'move-in-move-out-cleaning',
                'category' => 'Cleaning',
                'duration_minutes' => 240,
                'base_price' => 4499.00,
                'description' => 'Full empty-property reset including inside cabinets, oven, fridge, and window sills.',
                'is_active' => true,
            ],
            [
                'name' => 'Plumbing Leak & Fixture Repair',
                'slug' => 'plumbing-leak-fixture-repair',
                'category' => 'Repairs',
                'duration_minutes' => 90,
                'base_price' => 699.00,
                'description' => 'Diagnostics and repair for dripping faucets, pipe joints, drains, and water valves.',
                'is_active' => true,
            ],
            [
                'name' => 'Electrical Troubleshooting',
                'slug' => 'electrical-troubleshooting',
                'category' => 'Repairs',
                'duration_minutes' => 90,
                'base_price' => 799.00,
                'description' => 'Breaker trips, dead outlets, dimmer installations, and lighting circuit checks.',
                'is_active' => true,
            ],
            [
                'name' => 'HVAC Tune-Up & Repair',
                'slug' => 'hvac-tune-up-repair',
                'category' => 'Repairs',
                'duration_minutes' => 120,
                'base_price' => 1299.00,
                'description' => 'Filter replacement, coil inspection, thermostat calibration, and airflow balancing.',
                'is_active' => true,
            ],
            [
                'name' => 'Appliance Diagnostic & Fix',
                'slug' => 'appliance-diagnostic-fix',
                'category' => 'Repairs',
                'duration_minutes' => 75,
                'base_price' => 599.00,
                'description' => 'Troubleshooting for washers, dryers, dishwashers, refrigerators, and built-in ovens.',
                'is_active' => true,
            ],
            [
                'name' => 'Interior Layout Consultation',
                'slug' => 'interior-layout-consultation',
                'category' => 'Consultations',
                'duration_minutes' => 60,
                'base_price' => 1499.00,
                'description' => 'On-site walkthrough covering space planning, lighting, materials, and renovation scope.',
                'is_active' => true,
            ],
            [
                'name' => 'IT & Home Network Consultation',
                'slug' => 'it-home-network-consultation',
                'category' => 'Consultations',
                'duration_minutes' => 60,
                'base_price' => 999.00,
                'description' => 'Wi-Fi coverage audit, mesh router placement, smart-home setup, and office cabling advice.',
                'is_active' => true,
            ],
            [
                'name' => 'Property Maintenance Audit',
                'slug' => 'property-maintenance-audit',
                'category' => 'Consultations',
                'duration_minutes' => 90,
                'base_price' => 2499.00,
                'description' => 'Preventive checklist inspection for roofs, seals, plumbing, electrical panels, and HVAC.',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
