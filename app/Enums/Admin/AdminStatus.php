<?php

namespace App\Enums\Admin;


use App\Admin\Support\Enum;

enum AdminStatus: string
{
    use Enum;

    case Pending = "pending";
    case Approved = "approved";
    case Paused = "paused";

    public function badge(): string
    {
        return match ($this) {
            AdminStatus::Pending => 'bg-orange-lt',
            AdminStatus::Approved => 'bg-green-lt',
            AdminStatus::Paused => 'bg-red-lt',
        };
    }
}
