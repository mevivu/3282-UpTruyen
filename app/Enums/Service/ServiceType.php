<?php

namespace App\Enums\Service;


use App\Admin\Support\Enum;

enum ServiceType: string
{
    use Enum;

    case Repair = "repair";
    case Warranty = "warranty";
    case Maintenance = "maintenance";

    public static function getBadge(string $status): string
    {
        return match ($status) {
            ServiceType::Repair->value => 'bg-orange',
            ServiceType::Warranty->value => 'bg-blue',
            ServiceType::Maintenance->value => 'bg-red',
        };
    }
}
