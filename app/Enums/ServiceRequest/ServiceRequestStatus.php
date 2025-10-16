<?php

namespace App\Enums\ServiceRequest;


use App\Admin\Support\Enum;

enum ServiceRequestStatus: string
{
    use Enum;

    case Pending = "pending";
    case Approved = "approved";
    case Completed = "completed";
    case Rejected = "rejected";

    public static function getBadge(string $status): string
    {
        return match ($status) {
            ServiceRequestStatus::Pending->value => 'bg-orange',
            ServiceRequestStatus::Approved->value => 'bg-blue',
            ServiceRequestStatus::Completed->value => 'bg-green',
            ServiceRequestStatus::Rejected->value => 'bg-red',
        };
    }
}
