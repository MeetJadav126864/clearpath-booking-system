<?php

use App\Enums\BookingStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_reference')->unique();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 30);
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->date('preferred_date');
            $table->string('preferred_time', 5); // Stored as HH:MM for consistent cross-driver formatting
            $table->string('address');
            $table->string('city', 120)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('status', 30)->default(BookingStatus::Pending->value);
            $table->decimal('estimated_price', 8, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('preferred_date');
            $table->index('status');
            $table->index('customer_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
