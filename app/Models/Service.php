<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'duration_minutes',
        'base_price',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'base_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getFormattedDurationAttribute(): string
    {
        $hours = intdiv($this->duration_minutes, 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        }

        if ($hours > 0) {
            return $hours === 1 ? '1 hr' : "{$hours} hrs";
        }

        return "{$minutes} min";
    }

    public static function formatInr(float|int|string $amount): string
    {
        $numeric = round((float) $amount, 2);
        $isNegative = $numeric < 0;
        $formatted = number_format(abs($numeric), 2, '.', '');
        [$integer, $fraction] = explode('.', $formatted);

        if (strlen($integer) > 3) {
            $lastThree = substr($integer, -3);
            $rest = substr($integer, 0, -3);
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $integer = $rest . ',' . $lastThree;
        }

        return ($isNegative ? '-' : '') . '₹' . $integer . '.' . $fraction;
    }

    public function getFormattedPriceAttribute(): string
    {
        return self::formatInr($this->base_price);
    }
}
