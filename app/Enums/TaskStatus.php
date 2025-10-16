<?php

namespace App\Enums;

use App\Admin\Support\Enum;

enum TaskStatus: string
{
    use Enum;

    case NotProcessed = "not_processed";    // Chưa xử lý
    case Processing = "processing";         // Đang xử lý
    case Completed = "completed";           // Đã hoàn thành

    public static function getBadge(string $status): string
    {
        return match ($status) {
            TaskStatus::NotProcessed->value => 'bg-orange',
            TaskStatus::Processing->value => 'bg-blue',
            TaskStatus::Completed->value => 'bg-green',
        };
    }
}
