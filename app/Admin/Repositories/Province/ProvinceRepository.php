<?php

namespace App\Admin\Repositories\Province;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\Province\ProvinceRepositoryInterface;
use App\Models\Province;

class ProvinceRepository extends EloquentRepository implements ProvinceRepositoryInterface
{
    public function getModel()
    {
        return Province::class;
    }
    public function searchAllLimit($keySearch = '', $meta = [])
    {
        $limit = 10;
        $page = request()->input('page', 1);
        $this->instance = $this->model->where('name', 'like', "%{$keySearch}%");

        return $this->instance->paginate($limit, ['*'], 'page', $page);
    }
}
