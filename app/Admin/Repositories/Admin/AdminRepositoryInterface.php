<?php

namespace App\Admin\Repositories\Admin;

use App\Admin\Repositories\EloquentRepositoryInterface;
use App\Models\{Admin, Role, Business};

interface AdminRepositoryInterface extends EloquentRepositoryInterface
{
    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function getAllRoles();
    public function getAllBusinesses();
    public function syncAdminRoles($adminid, $rolesRequestArray);
    public function attachBusinesses(Admin $admin, array $businessesId);
    public function syncBusinesses(Admin $admin, array $businessesId);
    public function getAdminRestaurant($keySearch = '', $businessID = null);
    public function getEmployeeRestaurant($keySearch = '', $businessID = null);
    public function updateObject($user, $data);
}
