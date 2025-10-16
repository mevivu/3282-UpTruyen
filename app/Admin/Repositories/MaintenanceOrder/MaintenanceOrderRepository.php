<?php

namespace App\Admin\Repositories\MaintenanceOrder;

use App\Admin\Repositories\EloquentRepository;
use App\Models\MaintenanceOrder;

class MaintenanceOrderRepository extends EloquentRepository implements MaintenanceOrderRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return MaintenanceOrder::class;
    }
}
