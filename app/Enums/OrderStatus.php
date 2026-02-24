<?php

namespace App\Enums;

enum OrderStatus: string
{
    case NEW = 'new';
    case ASSIGNED = 'assigned';
    case DELIVERING = 'delivering';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';

    public function canTransitionTo(self $next): bool
    {
        if ($next === self::CANCELLED) {
            return $this !== self::CANCELLED;
        }

        return match ($this) {
            self::NEW => in_array($next, [self::ASSIGNED]),
            self::ASSIGNED => in_array($next, [self::DELIVERING]),
            self::DELIVERING => in_array($next, [self::DELIVERED]),
            default => false,
        };
    }
}
