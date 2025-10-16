<?php

namespace App\Enums\Payment;

use App\Admin\Support\Enum;

enum PaymentMethod: string
{
    use Enum;

    case COD = "cod";
    case BankTransfer = "bank_transfer";
}
