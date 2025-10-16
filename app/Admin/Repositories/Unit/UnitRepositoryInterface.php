<?php

namespace App\Admin\Repositories\Unit;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface UnitRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10);
}
