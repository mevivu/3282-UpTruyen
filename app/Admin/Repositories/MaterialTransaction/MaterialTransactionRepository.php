<?php

namespace App\Admin\Repositories\MaterialTransaction;

use App\Admin\Repositories\EloquentRepository;
use App\Models\MaterialTransaction;

class MaterialTransactionRepository extends EloquentRepository implements MaterialTransactionRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return MaterialTransaction::class;
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }
}
