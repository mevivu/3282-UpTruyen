<?php

namespace App\Api\V1\Repositories\AdminRestaurant;

use App\Admin\Repositories\EloquentRepository;
use App\Api\V1\Repositories\AdminRestaurant\AdminRestaurantRepositoryInterface;
use App\Models\Admin;

class AdminRestaurantRepository extends EloquentRepository implements AdminRestaurantRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Admin::class;
    }
    public function findByKey($key, $value)
    {
        $this->instance = $this->model->where($key, $value)->first();
        return $this->instance;
    }

    public function updateObject($instance, $data)
    {
        $instance->update($data);
        return $instance;
    }
}
