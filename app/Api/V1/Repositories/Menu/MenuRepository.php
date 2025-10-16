<?php

namespace App\Api\V1\Repositories\Menu;

use App\Admin\Repositories\EloquentRepository;
use App\Api\V1\Repositories\Menu\MenuRepositoryInterface;
use App\Models\Menu;

class MenuRepository extends EloquentRepository implements MenuRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return Menu::class;
    }

    public function getMenusByCurrentUser()
    {
        $admin = auth('restaurant')->user();

        $menus = $this->model->whereHas('restaurant.admins', function ($q) use ($admin) {
            $q->where('admins.id', $admin->id);
        })->get();

        return $menus;
    }
}
