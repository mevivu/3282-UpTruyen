<?php

namespace App\Admin\Repositories\Material;

use App\Admin\Repositories\EloquentRepository;
use App\Models\Material;
use Illuminate\Pagination\LengthAwarePaginator;

class MaterialRepository extends EloquentRepository implements MaterialRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return Material::class;
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }

    public function searchAllLimit(string $keySearch = '', array $meta = [], int $limit = 10): LengthAwarePaginator
    {
        // Order by 'stock' ascending: items with low stock appear first
        $this->instance = $this->getQueryBuilderOrderBy('stock', 'ASC');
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
                ->orWhere('unit', 'LIKE', '%' . $key . '%')
                ->orWhere('description', 'LIKE', '%' . $key . '%');
        });
    }
}
