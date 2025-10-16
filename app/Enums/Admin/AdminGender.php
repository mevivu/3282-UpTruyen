<?php

namespace App\Enums\Admin;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

/**
 * @method static static Other()
 * @method static static Male()
 * @method static static Female()
 */
final class AdminGender extends Enum implements LocalizedEnum
{
    const Other = 0;
    const Male = 1;
    const Female = 2;
}
