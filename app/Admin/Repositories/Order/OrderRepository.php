<?php

namespace App\Admin\Repositories\Order;

use App\Admin\Repositories\EloquentRepository;
use App\Models\Order;

class OrderRepository extends EloquentRepository implements OrderRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return Order::class;
    }
}
