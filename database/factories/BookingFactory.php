<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $timeSlots = ['08:00', '09:00', '10:30', '11:00', '13:00', '14:30', '16:00', '17:30'];

        return [
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->numerify('+1 (555) ###-####'),
            'service_id' => fn () => Service::inRandomOrder()->value('id') ?? Service::create([
                'name' => 'Deep Home Cleaning',
                'slug' => 'deep-home-cleaning-' . fake()->unique()->numberBetween(100, 9999),
                'category' => 'Cleaning',
                'duration_minutes' => 180,
                'base_price' => 1999.00,
                'description' => 'Comprehensive top-to-bottom cleaning for apartments and houses.',
                'is_active' => true,
            ])->id,
            'preferred_date' => fake()->dateTimeBetween('today', '+30 days')->format('Y-m-d'),
            'preferred_time' => fake()->randomElement($timeSlots),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'postal_code' => fake()->postcode(),
            'status' => fake()->randomElement(BookingStatus::values()),
            'estimated_price' => fake()->randomFloat(2, 599, 4999),
            'notes' => fake()->optional(0.6)->sentence(),
        ];
    }
}
