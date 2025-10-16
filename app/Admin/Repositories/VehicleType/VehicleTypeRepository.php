<?php

namespace App\Admin\Repositories\VehicleType;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Models\VehicleType;
use Illuminate\Pagination\LengthAwarePaginator;

class VehicleTypeRepository extends EloquentRepository implements VehicleTypeRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return VehicleType::class;
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }

    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10): LengthAwarePaginator
    {
        $this->instance = $this->getQueryBuilderOrderBy();
        $this->getQueryBuilderFindByKey($keySearch);

        foreach ($meta as $key => $value) {
            $this->instance = $this->instance->where($key, $value);
        }

        return $this->instance->paginate($limit);
    }

    protected function getQueryBuilderFindByKey(string $key): void
    {
        $this->instance = $this->instance->where(function ($query) use ($key) {
            return $query
                ->orWhere('name', 'LIKE', '%' . $key . '%');
        });
    }
}
