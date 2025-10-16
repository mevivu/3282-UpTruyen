<?php

namespace App\Admin\Repositories\RepairOrderItem;

use App\Admin\Repositories\EloquentRepository;
use App\Models\RepairOrderItem;

class RepairOrderItemRepository extends EloquentRepository implements RepairOrderItemRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return RepairOrderItem::class;
    }
}
