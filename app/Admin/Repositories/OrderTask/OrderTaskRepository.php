<?php

namespace App\Admin\Repositories\OrderTask;

use App\Admin\Repositories\EloquentRepository;
use App\Models\OrderTask;

class OrderTaskRepository extends EloquentRepository implements OrderTaskRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return OrderTask::class;
    }
}
