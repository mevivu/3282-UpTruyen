<?php

namespace App\Enums\Notification;

use App\Admin\Support\Enum;

enum NotificationTarget: string
{
    use Enum;

    case Employee = 'employee';
    case Customer = 'customer';
}
