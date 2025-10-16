<?php

namespace App\Admin\Repositories\Employee;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\Employee\EmployeeRepositoryInterface;
use App\Models\{Admin};

class EmployeeRepository extends EloquentRepository implements EmployeeRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Admin::class;
    }

    public function searchAllLimit($keySearch = '', $role = [])
    {
        $this->getQueryBuilder(); // Khởi tạo query
        $this->getQueryBuilderFindByKey($keySearch); // Áp dụng tìm kiếm theo từ khóa

        $page = request()->input('page', 1);
        $limit = 10;

        if ($role) {
            // Lọc customer có liên kết với business cụ thể
            $this->instance->whereHas('roles', function ($query) use ($role) {
                $query->whereIn('name', $role);
            });
        }

        return $this->instance->paginate($limit, ['*'], 'page', $page);
    }


    protected function getQueryBuilderFindByKey($key): void
    {
        $this->instance = $this->instance->where(function ($query) use ($key) {
            return $query
                ->where('phone', 'LIKE', '%' . $key . '%')
                ->orWhere('firstname', 'LIKE', '%' . $key . '%')
                ->orWhere('id', 'LIKE', '%' . $key . '%')
                ->orWhere('lastname', 'LIKE', '%' . $key . '%');
        });
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }
}
