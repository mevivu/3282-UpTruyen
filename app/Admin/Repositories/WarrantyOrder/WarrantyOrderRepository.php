<?php

namespace App\Admin\Repositories\WarrantyOrder;

use App\Admin\Repositories\EloquentRepository;
use App\Models\WarrantyOrder;

class WarrantyOrderRepository extends EloquentRepository implements WarrantyOrderRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return WarrantyOrder::class;
    }
}
