<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Confirmed => 'Confirmed',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Pending => 'Awaiting confirmation and crew assignment.',
            self::Confirmed => 'Scheduled and confirmed with the customer.',
            self::InProgress => 'Service specialist is currently on site.',
            self::Completed => 'Service has been delivered and wrapped up.',
            self::Cancelled => 'Booking was cancelled and removed from dispatch.',
        };
    }

    public function cssClass(): string
    {
        return match ($this) {
            self::Pending => 'badge-pending',
            self::Confirmed => 'badge-confirmed',
            self::InProgress => 'badge-in-progress',
            self::Completed => 'badge-completed',
            self::Cancelled => 'badge-cancelled',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Ordered active progression steps for the detail page workflow bar.
     *
     * @return list<self>
     */
    public static function workflowSteps(): array
    {
        return [
            self::Pending,
            self::Confirmed,
            self::InProgress,
            self::Completed,
        ];
    }
}
