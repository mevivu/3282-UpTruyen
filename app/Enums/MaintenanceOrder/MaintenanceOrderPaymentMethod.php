<?php

namespace App\Enums\MaintenanceOrder;

use App\Admin\Support\Enum;

enum MaintenanceOrderPaymentMethod: string
{
    use Enum;

    case Cash = "cash";
    case BankTransfer = "bank_transfer";

    public static function getBadge(string $payment_method): string
    {
        return match ($payment_method) {
            MaintenanceOrderPaymentMethod::Cash->value => 'bg-green',
            MaintenanceOrderPaymentMethod::BankTransfer->value => 'bg-red',
        };
    }
}
