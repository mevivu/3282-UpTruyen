<?php

namespace App\Enums\Material;

use App\Admin\Support\Enum;

enum MaterialTransactionType: string
{
    use Enum;

    case Import = "import";
    case Export = "export";

    public function badge(): string
    {
        return match ($this) {
            self::Import => 'bg-blue',
            self::Export => 'bg-cyan',
        };
    }
}
