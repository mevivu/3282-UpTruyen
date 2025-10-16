<?php

namespace App\Admin\Repositories\ServiceRequest;

use App\Admin\Repositories\EloquentRepository;
use App\Models\ServiceRequest;

class ServiceRequestRepository extends EloquentRepository implements ServiceRequestRepositoryInterface
{
    public function getModel()
    {
        return ServiceRequest::class;
    }
}
