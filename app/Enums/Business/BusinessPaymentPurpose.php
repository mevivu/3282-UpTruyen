<?php

namespace App\Enums\Business;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

/**
 * @method static static BusinessWalletDeposit()
 * @method static static BusinessWalletWithdrawal()
 */
final class BusinessPaymentPurpose extends Enum implements LocalizedEnum
{
    const BusinessWalletDeposit = 1; // Nạp tiền vào ví doanh nghiệp
    const BusinessWalletWithdrawal = 2; // Rút tiền từ ví doanh nghiệp
}
