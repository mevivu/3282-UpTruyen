<?php

namespace App\Admin\Http\Controllers;

use App\Admin\Traits\AdminResponse;
use App\Traits\ApiResponse;

class Controller extends BaseController
{
    use AdminResponse;
    use ApiResponse;
    protected $repository;

    protected $service;
}
