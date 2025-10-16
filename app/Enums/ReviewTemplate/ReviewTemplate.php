<?php

namespace App\Enums\ReviewTemplate;

use App\Admin\Support\Enum;

enum ReviewTemplate: string
{
    use Enum;

    case Restaurant = "restaurant";
    case Employee = "employee";
    case Business = "business";

    public function badge(): string
    {
        return match ($this) {
            self::Restaurant => 'bg-blue',
            self::Employee => 'bg-cyan',
            self::Business => 'bg-orange',
        };
    }

    public static function getBadge($value): string
    {
        switch ($value) {
            case self::Restaurant->value:
                return '<span class="badge bg-primary">Đánh giá nhà hàng</span>';
            case self::Employee->value:
                return '<span class="badge bg-success">Đánh giá tài xế</span>';
            case self::Business->value:
                return '<span class="badge bg-success">Đánh giá doanh nghiệp</span>';
            default:
                return '<span class="badge bg-light">Không xác định</span>';
        }
    }
}
