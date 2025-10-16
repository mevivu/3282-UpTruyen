<?php

namespace App\Enums\Customer;

use App\Admin\Support\Enum;

enum CustomerStatus: string
{
    use Enum;

    case FirstApproach = 'first_approach';
    case QuotationSent = 'quotation_sent';
    case CarViewed = 'car_viewed';

    public function badge(): string
    {
        return match ($this) {
            CustomerStatus::FirstApproach => 'bg-green',
            CustomerStatus::QuotationSent => 'bg-yellow',
            CustomerStatus::CarViewed => 'bg-red',
        };
    }
}
