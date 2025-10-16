<?php

namespace App\Admin\Repositories\MaintenanceOrderItem;

use App\Admin\Repositories\EloquentRepository;
use App\Models\MaintenanceOrderItem;

class MaintenanceOrderItemRepository extends EloquentRepository implements MaintenanceOrderItemRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return MaintenanceOrderItem::class;
    }
}
