<?php

namespace App\Admin\Repositories\Department;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface DepartmentRepositoryInterface extends EloquentRepositoryInterface {
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10);
}
