<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $servicesBySlug = Service::pluck('id', 'slug');
        $pricesBySlug = Service::pluck('base_price', 'slug');

        if ($servicesBySlug->isEmpty()) {
            $this->call(ServiceSeeder::class);
            $servicesBySlug = Service::pluck('id', 'slug');
            $pricesBySlug = Service::pluck('base_price', 'slug');
        }

        $today = now();

        $bookings = [
            [
                'booking_reference' => 'BK-2026-1001',
                'customer_name' => 'Maya Patel',
                'customer_email' => 'maya.patel@example.com',
                'customer_phone' => '+1 (512) 483-2910',
                'service_slug' => 'deep-home-cleaning',
                'preferred_date' => $today->copy()->format('Y-m-d'),
                'preferred_time' => '09:00',
                'address' => '418 Barton Springs Rd, Apt 3B',
                'city' => 'Austin',
                'postal_code' => '78704',
                'status' => BookingStatus::Confirmed,
                'notes' => 'Two-bedroom apartment. Pets are kept in the balcony room. Eco-friendly solutions preferred.',
            ],
            [
                'booking_reference' => 'BK-2026-1002',
                'customer_name' => 'Daniel Brooks',
                'customer_email' => 'daniel.brooks@example.com',
                'customer_phone' => '+1 (512) 609-4418',
                'service_slug' => 'plumbing-leak-fixture-repair',
                'preferred_date' => $today->copy()->format('Y-m-d'),
                'preferred_time' => '11:30',
                'address' => '1204 Oak Ridge Dr',
                'city' => 'Austin',
                'postal_code' => '78702',
                'status' => BookingStatus::InProgress,
                'notes' => 'Slow leak under the kitchen sink trap. Shutoff valve is accessible inside the lower cabinet.',
            ],
            [
                'booking_reference' => 'BK-2026-1003',
                'customer_name' => 'Hannah Lindstrom',
                'customer_email' => 'h.lindstrom@example.com',
                'customer_phone' => '+1 (512) 774-8203',
                'service_slug' => 'interior-layout-consultation',
                'preferred_date' => $today->copy()->format('Y-m-d'),
                'preferred_time' => '15:00',
                'address' => '89 West Ave, Suite 400',
                'city' => 'Austin',
                'postal_code' => '78701',
                'status' => BookingStatus::Confirmed,
                'notes' => 'Consulting on open-plan studio reconfiguration for a 6-person architecture team.',
            ],
            [
                'booking_reference' => 'BK-2026-1004',
                'customer_name' => 'Carlos Mendez',
                'customer_email' => 'cmendez@example.com',
                'customer_phone' => '+1 (512) 339-1925',
                'service_slug' => 'hvac-tune-up-repair',
                'preferred_date' => $today->copy()->addDay()->format('Y-m-d'),
                'preferred_time' => '10:00',
                'address' => '2310 Lamar Blvd',
                'city' => 'Austin',
                'postal_code' => '78705',
                'status' => BookingStatus::Pending,
                'notes' => 'Upstairs zone takes longer to cool than downstairs. Thermostat is a Nest 4th Gen.',
            ],
            [
                'booking_reference' => 'BK-2026-1005',
                'customer_name' => 'Priya Nair',
                'customer_email' => 'priya.nair@example.com',
                'customer_phone' => '+1 (512) 892-5104',
                'service_slug' => 'office-studio-sanitization',
                'preferred_date' => $today->copy()->addDay()->format('Y-m-d'),
                'preferred_time' => '18:00',
                'address' => '600 Congress Ave, Floor 12',
                'city' => 'Austin',
                'postal_code' => '78701',
                'status' => BookingStatus::Confirmed,
                'notes' => 'Check in at ground-floor concierge for after-hours elevator pass.',
            ],
            [
                'booking_reference' => 'BK-2026-1006',
                'customer_name' => 'Owen Gallagher',
                'customer_email' => 'owen.g@example.com',
                'customer_phone' => '+1 (512) 504-7731',
                'service_slug' => 'electrical-troubleshooting',
                'preferred_date' => $today->copy()->addDays(2)->format('Y-m-d'),
                'preferred_time' => '08:30',
                'address' => '742 Maple Crest Ln',
                'city' => 'Round Rock',
                'postal_code' => '78664',
                'status' => BookingStatus::Pending,
                'notes' => 'GFCI outlet in the garage trips repeatedly whenever the freezer compressor cycles.',
            ],
            [
                'booking_reference' => 'BK-2026-1007',
                'customer_name' => 'Mei-Ling Zhou',
                'customer_email' => 'meiling.zhou@example.com',
                'customer_phone' => '+1 (512) 641-9082',
                'service_slug' => 'it-home-network-consultation',
                'preferred_date' => $today->copy()->addDays(3)->format('Y-m-d'),
                'preferred_time' => '14:00',
                'address' => '1550 Cedar Bend Dr',
                'city' => 'Austin',
                'postal_code' => '78758',
                'status' => BookingStatus::Pending,
                'notes' => 'Dead zones in back office and patio. Would like recommendations for hardwired access points.',
            ],
            [
                'booking_reference' => 'BK-2026-1008',
                'customer_name' => 'Sofia Alvarez',
                'customer_email' => 'sofia.alvarez@example.com',
                'customer_phone' => '+1 (512) 288-3194',
                'service_slug' => 'move-in-move-out-cleaning',
                'preferred_date' => $today->copy()->addDays(4)->format('Y-m-d'),
                'preferred_time' => '09:30',
                'address' => '310 East 5th St, Unit 804',
                'city' => 'Austin',
                'postal_code' => '78701',
                'status' => BookingStatus::Confirmed,
                'notes' => 'Unit will be completely empty. Keys available in lockbox #4419.',
            ],
            [
                'booking_reference' => 'BK-2026-1009',
                'customer_name' => 'Liam O’Connor',
                'customer_email' => 'liam.oconnor@example.com',
                'customer_phone' => '+1 (512) 417-6620',
                'service_slug' => 'appliance-diagnostic-fix',
                'preferred_date' => $today->copy()->subDay()->format('Y-m-d'),
                'preferred_time' => '13:00',
                'address' => '911 Sycamore St',
                'city' => 'Cedar Park',
                'postal_code' => '78613',
                'status' => BookingStatus::Completed,
                'notes' => 'Replaced dishwasher drain pump gasket and tested full rinse cycle.',
            ],
            [
                'booking_reference' => 'BK-2026-1010',
                'customer_name' => 'Nadia Hassan',
                'customer_email' => 'nadia.hassan@example.com',
                'customer_phone' => '+1 (512) 950-1147',
                'service_slug' => 'property-maintenance-audit',
                'preferred_date' => $today->copy()->subDays(2)->format('Y-m-d'),
                'preferred_time' => '10:30',
                'address' => '2054 Riverview Terrace',
                'city' => 'Austin',
                'postal_code' => '78741',
                'status' => BookingStatus::Completed,
                'notes' => 'Pre-lease inspection completed. Report emailed to landlord with two minor caulking notes.',
            ],
            [
                'booking_reference' => 'BK-2026-1011',
                'customer_name' => 'Trevor Kim',
                'customer_email' => 'trevor.kim@example.com',
                'customer_phone' => '+1 (512) 713-5529',
                'service_slug' => 'deep-home-cleaning',
                'preferred_date' => $today->copy()->subDays(3)->format('Y-m-d'),
                'preferred_time' => '16:00',
                'address' => '520 Guadalupe St, Apt 1102',
                'city' => 'Austin',
                'postal_code' => '78701',
                'status' => BookingStatus::Cancelled,
                'notes' => 'Customer rescheduled out of town and requested cancellation 48 hours in advance.',
            ],
            [
                'booking_reference' => 'BK-2026-1012',
                'customer_name' => 'Elena Rostova',
                'customer_email' => 'elena.rostova@example.com',
                'customer_phone' => '+1 (512) 391-8402',
                'service_slug' => 'plumbing-leak-fixture-repair',
                'preferred_date' => $today->copy()->addDays(5)->format('Y-m-d'),
                'preferred_time' => '11:00',
                'address' => '1802 Manor Rd',
                'city' => 'Austin',
                'postal_code' => '78722',
                'status' => BookingStatus::Confirmed,
                'notes' => 'Install replacement shower head and check guest bathroom toilet fill valve.',
            ],
            [
                'booking_reference' => 'BK-2026-1013',
                'customer_name' => 'Benjamin Carter',
                'customer_email' => 'ben.carter@example.com',
                'customer_phone' => '+1 (512) 552-9013',
                'service_slug' => 'interior-layout-consultation',
                'preferred_date' => $today->copy()->addDays(6)->format('Y-m-d'),
                'preferred_time' => '13:30',
                'address' => '409 Congress Ave',
                'city' => 'Austin',
                'postal_code' => '78701',
                'status' => BookingStatus::Pending,
                'notes' => 'Reception desk refresh and acoustic panel guidance for boutique dental office.',
            ],
            [
                'booking_reference' => 'BK-2026-1014',
                'customer_name' => 'Aisha Mensah',
                'customer_email' => 'aisha.mensah@example.com',
                'customer_phone' => '+1 (512) 824-3376',
                'service_slug' => 'office-studio-sanitization',
                'preferred_date' => $today->copy()->addDays(7)->format('Y-m-d'),
                'preferred_time' => '17:30',
                'address' => '1010 South First St, Suite 2B',
                'city' => 'Austin',
                'postal_code' => '78704',
                'status' => BookingStatus::Confirmed,
                'notes' => 'Weekly studio turnover cleaning prior to weekend client workshops.',
            ],
        ];

        foreach ($bookings as $row) {
            $slug = $row['service_slug'];
            unset($row['service_slug']);

            Booking::updateOrCreate(
                ['booking_reference' => $row['booking_reference']],
                [
                    ...$row,
                    'service_id' => $servicesBySlug[$slug],
                    'estimated_price' => $pricesBySlug[$slug],
                ]
            );
        }
    }
}
