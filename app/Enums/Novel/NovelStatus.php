<?php

namespace App\Enums\Novel;

use App\Admin\Support\Enum;

enum NovelStatus: int
{
    use Enum;

    case Published = 1;
    case Draft = 2;

    public function badge(): string
    {
        return match ($this) {
            NovelStatus::Published => 'bg-green',
            NovelStatus::Draft => 'bg-red',
        };
    }
}
