<?php

namespace App\Admin\Repositories\Customer;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface CustomerRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function searchAllLimit($keySearch = '', $role = null);
}
