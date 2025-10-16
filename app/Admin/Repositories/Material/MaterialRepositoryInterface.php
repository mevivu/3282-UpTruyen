<?php

namespace App\Admin\Repositories\Material;

use App\Admin\Repositories\EloquentRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

interface MaterialRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10): LengthAwarePaginator;
}
