<?php

namespace App\Enums\Vehicle;

use App\Admin\Support\Enum;

enum Transmission: string
{
    use Enum;

    case Automatic = "automatic"; //Hộp số tự động
    case Manual = "manual"; //Hộp số sàn
    case CTV = "ctv"; //Hộp số ctv

    public function badge(): string
    {
        return match ($this) {
            self::Automatic => 'bg-blue',
            self::Manual => 'bg-yellow',
            self::CTV => 'bg-green',
        };
    }
}
