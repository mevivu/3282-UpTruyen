<?php

namespace App\Admin\Repositories\Brand;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\Brand\BrandRepositoryInterface;
use App\Models\Brand;
use Illuminate\Pagination\LengthAwarePaginator;

class BrandRepository extends EloquentRepository implements BrandRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Brand::class;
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
