<?php

namespace App\Api\V1\Repositories\ServiceRequest;

use App\Admin\Repositories\EloquentRepositoryInterface;
use Illuminate\Http\Request;

interface ServiceRequestRepositoryInterface extends EloquentRepositoryInterface
{
    public function getWithDetails($id);
    public function getMyServiceRequests(Request $request);
}
