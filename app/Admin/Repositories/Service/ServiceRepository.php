<?php

namespace App\Admin\Repositories\Service;

use App\Admin\Repositories\EloquentRepository;
use App\Models\Service;

class ServiceRepository extends EloquentRepository implements ServiceRepositoryInterface
{
    public function getModel()
    {
        return Service::class;
    }
}
