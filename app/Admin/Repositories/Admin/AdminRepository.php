<?php

namespace App\Admin\Repositories\Admin;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\Admin\AdminRepositoryInterface;
use App\Models\{Admin, Role, Business};

class AdminRepository extends EloquentRepository implements AdminRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Admin::class;
    }

    public function getAdminRestaurant($keySearch = '', $businessID = null)
    {
        $query = $this->model->whereHas('roles', function ($q) {
            $q->whereIn('name', ['restaurant']);
        });

        $user = auth('admin')->user();

        if ($user->hasRole('superAdmin')) {
            // superAdmin: truy xuất mọi thứ, chỉ lọc theo businessID nếu có
            if ($businessID) {
                $query->whereHas('admin_restaurant_businesses', function ($q) use ($businessID) {
                    $q->where('business_id', $businessID)
                        ->where('is_approved', 1);
                });
            }
        } else {
            // Phân loại user để xác định cách lấy business
            $businessIds = $user->businesses()->pluck('id');

            if ($businessIds->contains($businessID)) {
                $query->whereHas('admin_restaurant_businesses', function ($q) use ($businessID) {
                    $q->where('business_id', $businessID)
                        ->where('is_approved', 1);
                });
            } else {
                return collect();
            }
        }

        if ($keySearch) {
            $query->where(function ($q) use ($keySearch) {
                $q->where('name', 'LIKE', "%$keySearch%")
                    ->orWhere('email', 'LIKE', "%$keySearch%");
            });
        }

        return $query->get();
    }

    public function getPartner($keySearch = '')
    {
        $query = $this->model->whereHas('roles', function ($q) {
            $q->whereIn('name', ['partner']);
        });

        $user = auth('admin')->user();

        if ($user) {
            if ($keySearch) {
                $query->where(function ($q) use ($keySearch) {
                    $q->where('name', 'LIKE', "%$keySearch%")
                        ->orWhere('email', 'LIKE', "%$keySearch%");
                });
            }

            return $query->get();
        }
        return collect();
    }

    public function getEmployeeRestaurant($keySearch = '', $businessID = null)
    {
        $query = $this->model->whereHas('roles', function ($q) {
            $q->whereIn('name', ['restaurantEmployee']);
        });

        $user = auth('admin')->user();

        if ($user->hasRole('superAdmin')) {
            // superAdmin: truy xuất mọi thứ, chỉ lọc theo businessID nếu có
            if ($businessID) {
                $query->whereHas('admin_restaurant_businesses', function ($q) use ($businessID) {
                    $q->where('business_id', $businessID)
                        ->where('is_approved', 1);
                });
            }
        } else {
            // Phân loại user để xác định cách lấy business
            $businessIds = $user->businesses()->pluck('id');

            if ($businessIds->contains($businessID)) {
                $query->whereHas('admin_restaurant_businesses', function ($q) use ($businessID) {
                    $q->where('business_id', $businessID)
                        ->where('is_approved', 1);
                });
            } else {
                return collect();
            }
        }

        if ($keySearch) {
            $query->where(function ($q) use ($keySearch) {
                $q->where('name', 'LIKE', "%$keySearch%")
                    ->orWhere('email', 'LIKE', "%$keySearch%");
            });
        }

        return $query->get();
    }




    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->with('roles')->orderBy($column, $sort);
        return $this->instance;
    }
    public function getAllRoles()
    {
        return Role::all();
    }

    public function getAllRolesByGuardName($guardName)
    {
        return Role::where('guard_name', $guardName)->get();
    }

    public function syncAdminRoles($adminid, $rolesRequestArray)
    {
        $admin = Admin::findOrFail($adminid); // Tìm trong Model Admin có admin id không
        $admin->syncRoles($rolesRequestArray); // Đồng bộ lại các Roles của Admin
        return 1;
    }

    public function getAllBusinesses()
    {
        return Business::all();
    }

    public function attachBusinesses(Admin $admin, array $businessesId)
    {
        return $admin->businesses()->attach($businessesId);
    }

    public function syncBusinesses(Admin $admin, array $businessesId)
    {
        return $admin->businesses()->sync($businessesId);
    }

    public function updateObject($user, $data)
    {
        return $user->update($data);
    }
}
