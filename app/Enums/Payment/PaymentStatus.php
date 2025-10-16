<?php

namespace App\Enums\Payment;

use App\Admin\Support\Enum;

enum PaymentStatus: string
{
    use Enum;
    case UNPAID = "unpaid";
    case PAID = "paid";
}
