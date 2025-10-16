<?php

namespace App\Enums\Restaurant;

use App\Admin\Support\Enum;

enum DayOfWeek: string
{
    use Enum;

    case Monday = "monday";
    case Tuesday = "tuesday";
    case Wednesday = "wednesday";
    case Thursday = "thursday";
    case Friday = "friday";
    case Saturday = "saturday";
    case Sunday = "sunday";

    public function badge(): string
    {
        return match ($this) {
            self::Monday => 'bg-blue',
            self::Tuesday => 'bg-cyan',
            self::Wednesday => 'bg-green',
            self::Thursday => 'bg-yellow',
            self::Friday => 'bg-orange',
            self::Saturday => 'bg-purple',
            self::Sunday => 'bg-red',
        };
    }
}
