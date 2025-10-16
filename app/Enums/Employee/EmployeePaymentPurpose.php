<?php

namespace App\Enums\Employee;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

final class EmployeePaymentPurpose extends Enum implements LocalizedEnum
{
    const EmployeeWalletDeposit = 1; // Nạp tiền
    const EmployeeWalletWithdrawal = 2; // Rút tiền
    const Other = 3; // Khác
    const OrderConfirmPayment = 4; //Nhận đơn hàng
    const OrderPaymentReturn = 5; //Hoàn tiền khi khách hủy đơn

    public static function getBadge(int $value): string
    {
        return match ($value) {
            self::EmployeeWalletDeposit => 'badge bg-green',
            self::EmployeeWalletWithdrawal => 'badge bg-red',
            self::OrderConfirmPayment => 'badge bg-primary',
            self::OrderPaymentReturn => 'badge bg-orange',
            default => 'badge',
        };
    }
}
