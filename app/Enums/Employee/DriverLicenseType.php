<?php

namespace App\Enums\Employee;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

/**
 * @method static static BikeDriver()
 * @method static static CarDriver()
 * @method static static HouseCleaner()
 */
final class DriverLicenseType extends Enum implements LocalizedEnum
{
    const A1 = 'a1';
    const A2 = 'a2';
    const A3 = 'a3';
    const A4 = 'a4';
    const B1 = 'b1';
    const B2 = 'b2';
    const C = 'c';
    const D = 'd';
    const E = 'e';
    const F = 'f';
}
