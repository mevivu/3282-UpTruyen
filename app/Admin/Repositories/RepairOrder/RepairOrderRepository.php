<?php

namespace App\Admin\Repositories\RepairOrder;

use App\Admin\Repositories\EloquentRepository;
use App\Models\RepairOrder;

class RepairOrderRepository extends EloquentRepository implements RepairOrderRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return RepairOrder::class;
    }
}
