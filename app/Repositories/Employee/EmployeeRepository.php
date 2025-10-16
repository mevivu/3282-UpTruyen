<?php

namespace App\Repositories\Employee;
use App\Admin\Repositories\EloquentRepository;
use App\Repositories\Employee\EmployeeRepositoryInterface;
use App\Models\Employee;

class EmployeeRepository extends EloquentRepository implements EmployeeRepositoryInterface
{

    protected $select = [];

    public function getModel(){
        return Employee::class;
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