<?php

namespace App\Admin\Repositories\VehicleType;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface VehicleTypeRepositoryInterface extends EloquentRepositoryInterface {
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10);
}
