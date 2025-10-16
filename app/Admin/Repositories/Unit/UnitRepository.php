<?php

namespace App\Admin\Repositories\Unit;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\Unit\UnitRepositoryInterface;
use App\Models\Unit;
use Illuminate\Pagination\LengthAwarePaginator;

class UnitRepository extends EloquentRepository implements UnitRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Unit::class;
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
                ->orWhere('name', 'LIKE', '%' . $key . '%')
                ->orWhere('symbol', 'LIKE', '%' . $key . '%')
                ->orWhere('description', 'LIKE', '%' . $key . '%');
        });
    }
}
