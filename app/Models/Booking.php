<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_reference',
        'customer_name',
        'customer_email',
        'customer_phone',
        'service_id',
        'preferred_date',
        'preferred_time',
        'address',
        'city',
        'postal_code',
        'status',
        'estimated_price',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'status' => BookingStatus::class,
            'estimated_price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            if (empty($booking->booking_reference)) {
                $booking->booking_reference = self::generateUniqueReference();
            }

            if (empty($booking->status)) {
                $booking->status = BookingStatus::Pending;
            }
        });
    }

    public static function generateUniqueReference(): string
    {
        $year = now()->format('Y');

        do {
            $suffix = strtoupper(Str::random(5));
            $reference = "BK-{$year}-{$suffix}";
        } while (self::where('booking_reference', $reference)->exists());

        return $reference;
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Apply search and multi-criteria filtering to the booking query.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $term = '%' . addcslashes($search, '%_\\') . '%';
            $query->where(function (Builder $q) use ($term): void {
                $q->where('customer_name', 'like', $term)
                    ->orWhere('customer_email', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term)
                    ->orWhere('booking_reference', 'like', $term)
                    ->orWhere('address', 'like', $term)
                    ->orWhere('city', 'like', $term);
            });
        }

        if (! empty($filters['service_id'])) {
            $query->where('service_id', $filters['service_id']);
        }

        if (! empty($filters['category'])) {
            $category = (string) $filters['category'];
            $query->whereHas('service', function (Builder $q) use ($category): void {
                $q->where('category', $category);
            });
        }

        if (! empty($filters['status']) && in_array($filters['status'], BookingStatus::values(), true)) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['date'])) {
            $query->whereDate('preferred_date', (string) $filters['date']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('preferred_date', '>=', (string) $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('preferred_date', '<=', (string) $filters['date_to']);
        }

        return $query;
    }

    public function getFormattedTimeAttribute(): string
    {
        try {
            return Carbon::createFromFormat('H:i', substr((string) $this->preferred_time, 0, 5))->format('g:i A');
        } catch (\Throwable) {
            return (string) $this->preferred_time;
        }
    }

    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->postal_code,
        ], fn (?string $value): bool => filled($value));

        return implode(', ', $parts);
    }

    public function getFormattedPriceAttribute(): string
    {
        $price = $this->estimated_price ?? $this->service?->base_price ?? 0;

        return '$' . number_format((float) $price, 2);
    }

    public function getIsUpcomingAttribute(): bool
    {
        if (! $this->preferred_date) {
            return false;
        }

        return $this->preferred_date->isToday() || $this->preferred_date->isFuture();
    }
}
