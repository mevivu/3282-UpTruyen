<?php

namespace App\Enums\Order;

use App\Admin\Support\Enum;

enum OrderType: string
{
    use Enum;

    case BookVehicle = "book_vehicle";
    case DesignRequest = "design_request";

    public static function getBadge(string $status): string
    {
        return match ($status) {
            OrderType::BookVehicle->value => 'bg-blue',
            OrderType::DesignRequest->value => 'bg-purple',
        };
    }
}
