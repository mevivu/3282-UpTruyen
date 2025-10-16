<?php

namespace App\Enums\Admin;


use App\Admin\Support\Enum;

enum Gender: int
{
    use Enum;

    case Other = 1;
    case Male = 2;
    case Female = 3;

    public function badge(): string
    {
        return match ($this) {
            Gender::Other => 'bg-orange-lt',
            Gender::Male => 'bg-green-lt',
            Gender::Female => 'bg-red-lt',
        };
    }
}
