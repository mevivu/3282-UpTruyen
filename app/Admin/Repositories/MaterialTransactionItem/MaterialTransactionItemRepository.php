<?php

namespace App\Admin\Repositories\MaterialTransactionItem;

use App\Admin\Repositories\EloquentRepository;
use App\Models\MaterialTransactionItem;

class MaterialTransactionItemRepository extends EloquentRepository implements MaterialTransactionItemRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return MaterialTransactionItem::class;
    }
}
