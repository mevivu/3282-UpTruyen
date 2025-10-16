<?php

namespace App\Admin\Repositories\Supplier;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface SupplierRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10);
}
