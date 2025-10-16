<?php

namespace App\Admin\Repositories\Customer;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Models\{Business, Customer};
use Illuminate\Support\Facades\DB;
use App\Enums\Customer\CustomerGender;


class CustomerRepository extends EloquentRepository implements CustomerRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Customer::class;
    }

    public function searchAllLimit($keySearch = '', $role = null)
    {
        $this->getQueryBuilder(); // Khởi tạo query, ví dụ Customer::query()
        $this->getQueryBuilderFindByKey($keySearch); // Lọc theo từ khóa

        $page = request()->input('page', 1);
        $limit = 10;

        // Nếu là superAdmin
        if (isSuperAdmin()) {
            if ($role) {
                // Lọc customer có liên kết với business cụ thể
                $this->instance->whereHas('roles', function ($query) use ($role) {
                    $query->where('name', $role);
                });
            }
        }
        if (isEmployee()) {
            $this->instance->where('admin_id', auth('admin')->id());
        }

        return $this->instance->paginate($limit, ['*'], 'page', $page);
    }



    protected function getQueryBuilderFindByKey($key): void
    {
        $this->instance = $this->instance->where(function ($query) use ($key) {
            return $query
                ->where('customer_phone', 'LIKE', '%' . $key . '%')
                ->orWhere('customer_firstname', 'LIKE', '%' . $key . '%')
                ->orWhere('id', 'LIKE', '%' . $key . '%')
                ->orWhere('customer_lastname', 'LIKE', '%' . $key . '%');
        });
    }


    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }


    // Xuất danh sách các Khách hàng của các doanh nghiệp
    // Tham số là 1 mảng danh sách các Business ID
    public function getCustomersByBusinesses(array $businessID)
    {
        // Lấy danh sách khách hàng từ các doanh nghiệp với business_id trong mảng
        return Customer::whereHas('businesses', function ($query) use ($businessID) {
            $query->whereIn('businesses.id', $businessID);
        })->get();
    }
}
