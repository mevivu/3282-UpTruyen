<?php

namespace App\Repositories\Customer;
use App\Admin\Repositories\EloquentRepository;
use App\Repositories\Customer\CustomerRepositoryInterface;
use App\Models\Customer;

class CustomerRepository extends EloquentRepository implements CustomerRepositoryInterface
{

    protected $select = [];

    public function getModel(){
        return Customer::class;
    }

    public function findBy(array $data){
        $this->getQueryBuilder();
        foreach($data as $key => $value){
            $this->instance = $this->instance->where($key, $value);
        }
        return $this->instance->firstOrFail();
    }
    public function updateObject($user, $data){
        $user->update($data);
        return $user;
    }
}