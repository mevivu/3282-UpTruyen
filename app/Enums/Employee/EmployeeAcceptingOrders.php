<?php

namespace App\Enums\Employee;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

/**
 * @method static static NotApproved()
 * @method static static Approved()
 */
final class EmployeeAcceptingOrders extends Enum implements LocalizedEnum
{
    const Off = 0; // Tắt app không nhận đơn
    const On = 1; // Bật app nhận đơn
}
