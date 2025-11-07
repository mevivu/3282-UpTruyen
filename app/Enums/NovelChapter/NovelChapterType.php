<?php

namespace App\Enums\NovelChapter;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

/**
 * @method static static Default()
 * @method static static Draft()
 */
final class NovelChapterType extends Enum implements LocalizedEnum
{
    const Default = 1;
    // const Video = 2;
}
