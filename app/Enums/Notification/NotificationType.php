<?php

namespace App\Enums\Notification;

use App\Admin\Support\Enum;

enum NotificationType: int
{
    use Enum;
    case All = 1;
    case One = 2;
}
