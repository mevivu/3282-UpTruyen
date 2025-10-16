<?php

namespace App\Enums\Order;

use App\Admin\Support\Enum;

enum OrderStatus: string
{
    use Enum;

    case Pending = "pending";
    case Processing = "processing";
    case Rejected = "rejected";
    case Completed = "completed";

    public static function getBadge(string $status): string
    {
        return match ($status) {
            OrderStatus::Pending->value => 'bg-orange',
            OrderStatus::Processing->value => 'bg-blue',
            OrderStatus::Rejected->value => 'bg-red',
            OrderStatus::Completed->value => 'bg-green',
        };
    }
}
