<?php

namespace App\Api\V1\Repositories\Service;

use App\Admin\Repositories\EloquentRepositoryInterface;
use Illuminate\Http\Request;

interface ServiceRepositoryInterface extends EloquentRepositoryInterface
{
    public function getServices(Request $request);
}
