<?php

namespace App\Admin\Repositories\WarrantyOrderItem;

use App\Admin\Repositories\EloquentRepository;
use App\Models\WarrantyOrderItem;

class WarrantyOrderItemRepository extends EloquentRepository implements WarrantyOrderItemRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return WarrantyOrderItem::class;
    }
}
