<?php

namespace App\Admin\Repositories\CustomerCategory;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface CustomerCategoryRepositoryInterface extends EloquentRepositoryInterface {
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10);
}
