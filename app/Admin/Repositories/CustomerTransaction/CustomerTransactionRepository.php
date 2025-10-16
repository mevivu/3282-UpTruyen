<?php

namespace App\Admin\Repositories\CustomerTransaction;
use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\CustomerTransaction\CustomerTransactionRepositoryInterface;
use App\Models\CustomerTransaction;


class CustomerTransactionRepository extends EloquentRepository implements CustomerTransactionRepositoryInterface
{

    protected $select = [];

    public function getModel(){
        return CustomerTransaction::class;
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC'){
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }

}