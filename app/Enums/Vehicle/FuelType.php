<?php

namespace App\Enums\Vehicle;

use App\Admin\Support\Enum;

enum FuelType: string
{
    use Enum;

    case Diesel = "diesel"; //Dầu
    case Gasoline = "gasoline"; //Xăng
    case Electric = "electric"; //Điện
    case Hybrid = "hybrid";

    public function badge(): string
    {
        return match ($this) {
            self::Diesel => 'bg-blue',
            self::Gasoline => 'bg-green',
            self::Electric => 'bg-yellow',
            self::Hybrid => 'bg-gray',
        };
    }
}
