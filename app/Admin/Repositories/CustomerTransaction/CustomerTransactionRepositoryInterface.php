<?php

namespace App\Admin\Repositories\CustomerTransaction;
use App\Admin\Repositories\EloquentRepositoryInterface;
use App\Models\CustomerTransaction;

interface CustomerTransactionRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
}