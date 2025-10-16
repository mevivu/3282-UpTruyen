<?php

namespace App\Enums;


use App\Admin\Support\Enum;

enum DefaultStatus: string
{
    use Enum;

    case Pending = "pending";
    case Approved = "approved";
    case Rejected = "rejected";

    public static function getBadge(string $status): string
    {
        return match ($status) {
            DefaultStatus::Pending->value => 'bg-orange',
            DefaultStatus::Approved->value => 'bg-green',
            DefaultStatus::Rejected->value => 'bg-red',
        };
    }
}
