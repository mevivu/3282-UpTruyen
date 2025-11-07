<?php

namespace App\Enums\NovelChapter;

use App\Admin\Support\Enum;

enum NovelChapterStatus: int
{
    use Enum;

    case Published = 1;
    case Draft = 2;

    public function badge(): string
    {
        return match ($this) {
            NovelChapterStatus::Published => 'bg-green',
            NovelChapterStatus::Draft => 'bg-red',
        };
    }
}
