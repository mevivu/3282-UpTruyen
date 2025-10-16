<?php

namespace App\Enums\User;

use App\Admin\Support\Enum;

enum Gender: int
{
    use Enum;

    case Male = 1;
    case Female = 2;
    case Other = 3;
}
