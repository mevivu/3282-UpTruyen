<?php

namespace App\Enums\MaintenanceOrder;

use App\Admin\Support\Enum;

enum MaintenanceOrderStatus: string
{
    use Enum;

    case Pending = "pending";
    case AccountingDone = "accounting_done";
    case ProductionDone = "production_done";

    public static function getBadge(string $status): string
    {
        return match ($status) {
            MaintenanceOrderStatus::Pending->value => 'bg-orange',
            MaintenanceOrderStatus::ProductionDone->value => 'bg-green',
            MaintenanceOrderStatus::AccountingDone->value => 'bg-red',
        };
    }
}
