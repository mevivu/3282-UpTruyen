<?php

namespace App\Enums\Customer;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

/**
 * @method static static OrderPayment()
 */
final class CustomerPaymentPurpose extends Enum implements LocalizedEnum
{
    const OrderPayment = 1; // Thanh toán đơn hàng
}
