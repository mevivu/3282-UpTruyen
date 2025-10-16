<?php

namespace App\Admin\Repositories\MaterialTransaction;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface MaterialTransactionRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
}
