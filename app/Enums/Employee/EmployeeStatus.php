<?php

namespace App\Enums\Employee;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

/**
 * @method static static NotApproved()
 * @method static static Approved()
 */
final class EmployeeStatus extends Enum implements LocalizedEnum
{
    const NotApproved = 0; // Chưa duyệt
    const Approved = 1; // Đã duyệt
    const Suspended = 2; // Tạm ngưng
}
