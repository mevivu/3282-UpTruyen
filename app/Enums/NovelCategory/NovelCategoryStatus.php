<?php

namespace App\Enums\NovelCategory;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

/**
 * @method static static Published()
 * @method static static Draft()
 */
final class NovelCategoryStatus extends Enum implements LocalizedEnum
{
    const Published = 1;
    const Draft = 2;
}
