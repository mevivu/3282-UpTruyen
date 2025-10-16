<?php

namespace App\Enums\Restaurant;


use App\Admin\Support\Enum;

enum RestaurantStatus: string
{
    use Enum;

    case Open = "open";
    case Closed = "closed";
    case Paused = "paused";

    public function badge(): string
    {
        return match ($this) {
            RestaurantStatus::Open => 'bg-green',
            RestaurantStatus::Closed => 'bg-red',
            RestaurantStatus::Paused => 'bg-yellow',
        };
    }
}
