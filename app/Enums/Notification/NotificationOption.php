<?php

namespace App\Enums\Notification;

use App\Admin\Support\Enum;

enum NotificationOption: int
{
    use Enum;
    case Employee = 1;
    case Customer = 2;
}
