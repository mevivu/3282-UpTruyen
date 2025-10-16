<?php

namespace App\Admin\Repositories\MaterialCategory;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface MaterialCategoryRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10);
}
