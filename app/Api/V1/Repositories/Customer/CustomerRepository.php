<?php

namespace App\Api\V1\Repositories\Customer;

use App\Admin\Repositories\EloquentRepository;
use App\Api\V1\Repositories\Customer\CustomerRepositoryInterface;
use App\Models\Customer;

class CustomerRepository extends EloquentRepository implements CustomerRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Customer::class;
    }
    public function findByKey($key, $value)
    {
        $this->instance = $this->model->where($key, $value)->first();
        return $this->instance;
    }

    public function updateObject($customer, $data)
    {
        $customer->update($data);
        return $customer;
    }

    // Hàm thêm doanh nghiệp của Customer đó
    public function syncWithoutDetaching($arrBusinesses)
    {
        $this->model->businesses()->syncWithoutDetaching($arrBusinesses);
    }

    public function assignRoles($customer, array $rolesNames): bool
    {
        $customer->roles()->detach();
        foreach ($rolesNames as $roleName) {
            $customer->roles()->attach(\App\Models\Role::where('name', $roleName)->first());
        }
        return true;
    }
}
