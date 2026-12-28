<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceSeeder::class);
    }

    public function test_home_and_bookings_index_render_successfully(): void
    {
        $booking = Booking::factory()->create([
            'customer_name' => 'Aarav Sharma',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Bookings')
            ->assertSee($booking->booking_reference)
            ->assertSee('Aarav Sharma');

        $this->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Aarav Sharma');
    }

    public function test_services_catalog_renders_and_filters_by_category(): void
    {
        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('Deep Home Cleaning')
            ->assertSee('Plumbing Leak & Fixture Repair')
            ->assertSee('Interior Layout Consultation');

        $this->get(route('services.index', ['category' => 'Repairs']))
            ->assertOk()
            ->assertSee('Plumbing Leak & Fixture Repair')
            ->assertDontSee('Deep Home Cleaning');
    }

    public function test_create_form_renders_and_preselects_service_from_query(): void
    {
        $service = Service::where('slug', 'electrical-troubleshooting')->firstOrFail();

        $this->get(route('bookings.create', ['service_id' => $service->id]))
            ->assertOk()
            ->assertSee('Create Booking')
            ->assertSee('Electrical Troubleshooting');
    }

    public function test_can_create_booking_with_default_service_price(): void
    {
        $service = Service::where('slug', 'deep-home-cleaning')->firstOrFail();
        $date = now()->addDays(3)->format('Y-m-d');

        $response = $this->post(route('bookings.store'), [
            'customer_name' => 'Jordan Rivera',
            'customer_email' => 'jordan.rivera@example.com',
            'customer_phone' => '+1 (512) 555-0142',
            'service_id' => $service->id,
            'preferred_date' => $date,
            'preferred_time' => '10:30:00', // verify H:i:s normalization works
            'address' => '742 Evergreen Terrace',
            'city' => 'Austin',
            'postal_code' => '78704',
            'status' => BookingStatus::Pending->value,
            'notes' => 'Ring side doorbell.',
        ]);

        $booking = Booking::where('customer_email', 'jordan.rivera@example.com')->firstOrFail();

        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertEquals('10:30', $booking->preferred_time);
        $this->assertEquals($service->base_price, $booking->estimated_price);
        $this->assertSame('₹1,999.00', $booking->formatted_price);
        $this->assertSame('₹1,25,000.50', Service::formatInr(125000.5));
        $this->assertSame(BookingStatus::Pending, $booking->status);
        $this->assertMatchesRegularExpression('/^BK-\d{4}-[A-Z0-9]{5}$/', $booking->booking_reference);
    }

    public function test_create_validation_rejects_invalid_and_missing_fields(): void
    {
        $inactiveService = Service::create([
            'name' => 'Archived Service',
            'slug' => 'archived-service',
            'category' => 'Cleaning',
            'duration_minutes' => 60,
            'base_price' => 50.00,
            'is_active' => false,
        ]);

        $response = $this->from(route('bookings.create'))->post(route('bookings.store'), [
            'customer_name' => '',
            'customer_email' => 'not-an-email',
            'customer_phone' => 'abc!!',
            'service_id' => $inactiveService->id,
            'preferred_date' => now()->subDay()->format('Y-m-d'),
            'preferred_time' => '25:99',
            'address' => '12',
            'postal_code' => 'BAD@@CODE',
            'status' => 'unknown_status',
            'estimated_price' => -20,
        ]);

        $response->assertRedirect(route('bookings.create'));
        $response->assertSessionHasErrors([
            'customer_name',
            'customer_email',
            'customer_phone',
            'service_id',
            'preferred_date',
            'preferred_time',
            'address',
            'postal_code',
            'status',
            'estimated_price',
        ]);
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_show_page_displays_booking_and_same_slot_notice(): void
    {
        $date = now()->addDays(2)->format('Y-m-d');
        $service = Service::firstOrFail();

        $primary = Booking::factory()->create([
            'customer_name' => 'First Customer',
            'service_id' => $service->id,
            'preferred_date' => $date,
            'preferred_time' => '14:00',
            'status' => BookingStatus::Confirmed,
        ]);

        $other = Booking::factory()->create([
            'customer_name' => 'Second Customer',
            'service_id' => $service->id,
            'preferred_date' => $date,
            'preferred_time' => '14:00',
            'status' => BookingStatus::Pending,
        ]);

        $this->get(route('bookings.show', $primary))
            ->assertOk()
            ->assertSee($primary->booking_reference)
            ->assertSee('First Customer')
            ->assertSee('Scheduling notice:')
            ->assertSee($other->booking_reference);
    }

    public function test_can_update_past_booking_without_changing_its_date(): void
    {
        $pastDate = now()->subDays(5)->format('Y-m-d');
        $service = Service::firstOrFail();

        $booking = Booking::factory()->create([
            'service_id' => $service->id,
            'preferred_date' => $pastDate,
            'preferred_time' => '09:00',
            'status' => BookingStatus::Confirmed,
        ]);

        $response = $this->put(route('bookings.update', $booking), [
            'customer_name' => 'Updated Customer',
            'customer_email' => 'updated@example.com',
            'customer_phone' => '+1 555 222 3333',
            'service_id' => $service->id,
            'preferred_date' => $pastDate,
            'preferred_time' => '09:30',
            'address' => '500 Updated Avenue',
            'city' => 'Austin',
            'postal_code' => '78701',
            'status' => BookingStatus::Completed->value,
            'estimated_price' => '210.50',
            'notes' => 'Wrapped up successfully.',
        ]);

        $response->assertRedirect(route('bookings.show', $booking));

        $booking->refresh();
        $this->assertSame('Updated Customer', $booking->customer_name);
        $this->assertSame(BookingStatus::Completed, $booking->status);
        $this->assertSame('210.50', (string) $booking->estimated_price);
        $this->assertSame('09:30', $booking->preferred_time);
    }

    public function test_update_blocks_rescheduling_to_a_different_past_date(): void
    {
        $booking = Booking::factory()->create([
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
        ]);

        $response = $this->from(route('bookings.edit', $booking))
            ->put(route('bookings.update', $booking), [
                'customer_name' => $booking->customer_name,
                'customer_email' => $booking->customer_email,
                'customer_phone' => $booking->customer_phone,
                'service_id' => $booking->service_id,
                'preferred_date' => now()->subDays(2)->format('Y-m-d'),
                'preferred_time' => '10:00',
                'address' => $booking->address,
                'status' => BookingStatus::Confirmed->value,
            ]);

        $response->assertRedirect(route('bookings.edit', $booking));
        $response->assertSessionHasErrors('preferred_date');
    }

    public function test_can_quick_update_status_and_reject_invalid_status(): void
    {
        $booking = Booking::factory()->create(['status' => BookingStatus::Pending]);

        $this->from(route('bookings.show', $booking))
            ->patch(route('bookings.status', $booking), ['status' => BookingStatus::Confirmed->value])
            ->assertRedirect(route('bookings.show', $booking));

        $this->assertSame(BookingStatus::Confirmed, $booking->fresh()->status);

        $this->from(route('bookings.show', $booking))
            ->patch(route('bookings.status', $booking), ['status' => 'bogus'])
            ->assertSessionHasErrors('status');

        $this->assertSame(BookingStatus::Confirmed, $booking->fresh()->status);
    }

    public function test_can_delete_booking(): void
    {
        $booking = Booking::factory()->create();

        $this->delete(route('bookings.destroy', $booking))
            ->assertRedirect(route('bookings.index'));

        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }

    public function test_search_and_filters_by_customer_service_date_and_status(): void
    {
        $cleaning = Service::where('category', 'Cleaning')->firstOrFail();
        $repair = Service::where('category', 'Repairs')->firstOrFail();
        $dateA = now()->addDays(4)->format('Y-m-d');
        $dateB = now()->addDays(10)->format('Y-m-d');

        $match = Booking::factory()->create([
            'customer_name' => 'Elena Rostova',
            'customer_email' => 'elena@rostova.test',
            'service_id' => $cleaning->id,
            'preferred_date' => $dateA,
            'status' => BookingStatus::Confirmed,
        ]);

        $other = Booking::factory()->create([
            'customer_name' => 'Marcus Vance',
            'customer_email' => 'marcus@vance.test',
            'service_id' => $repair->id,
            'preferred_date' => $dateB,
            'status' => BookingStatus::Pending,
        ]);

        // Search by customer name
        $this->get(route('bookings.index', ['search' => 'Elena']))
            ->assertOk()
            ->assertSee($match->booking_reference)
            ->assertDontSee($other->booking_reference);

        // Filter by service
        $this->get(route('bookings.index', ['service_id' => $repair->id]))
            ->assertOk()
            ->assertSee($other->booking_reference)
            ->assertDontSee($match->booking_reference);

        // Filter by status
        $this->get(route('bookings.index', ['status' => BookingStatus::Confirmed->value]))
            ->assertOk()
            ->assertSee($match->booking_reference)
            ->assertDontSee($other->booking_reference);

        // Filter by exact date
        $this->get(route('bookings.index', ['date' => $dateA]))
            ->assertOk()
            ->assertSee($match->booking_reference)
            ->assertDontSee($other->booking_reference);

        // Filter by date range
        $this->get(route('bookings.index', ['date_from' => $dateB, 'date_to' => $dateB]))
            ->assertOk()
            ->assertSee($other->booking_reference)
            ->assertDontSee($match->booking_reference);

        // Combined filter
        $this->get(route('bookings.index', [
            'search' => 'elena@rostova.test',
            'category' => 'Cleaning',
            'status' => BookingStatus::Confirmed->value,
            'date' => $dateA,
        ]))
            ->assertOk()
            ->assertSee($match->booking_reference)
            ->assertDontSee($other->booking_reference);
    }
}
