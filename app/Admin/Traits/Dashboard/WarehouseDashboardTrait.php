<?php

namespace App\Admin\Traits\Dashboard;

use App\Models\Material;

trait WarehouseDashboardTrait
{
    protected function handleWarehouseDashboard($admin, array $data)
    {
        if ($admin->roles->contains('name', 'warehouseStaff') || $admin->roles->contains('name', 'warehouseManager')) {
            $totalMaterials = Material::count();
            $inStockMaterials = Material::where('stock', '>', 0)->count();
            $lowStockMaterials = Material::whereColumn('stock', '<', 'warning_level')
                ->where('stock', '>', 0)
                ->count();
            $outOfStockMaterials = Material::where('stock', 0)->count();

            $data['totalMaterials'] = $totalMaterials;
            $data['inStockMaterials'] = $inStockMaterials;
            $data['lowStockMaterials'] = $lowStockMaterials;
            $data['outOfStockMaterials'] = $outOfStockMaterials;

            return view($this->view['warehouseStaff'], compact('data'));
        }

        return null;
    }
}
