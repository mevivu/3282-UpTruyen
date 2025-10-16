<?php

namespace Database\Seeders;

use Artisan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TempSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $modules = [
            ['name' => 'QL Tiêu chí Đánh giá NV', 'description' => '<p>Quản lý tiêu chí đánh giá nhân viên</p>', 'key' => 'EmployeeEvaluationCriteria'],
        ];

        // Vietnamese translations for module names
        $moduleTranslations = [
            'EmployeeEvaluationCriteria' => 'Tiêu chí đánh giá nhân viên',
        ];

        // Insert modules and build module map
        $moduleMap = [];
        foreach ($modules as $module) {
            DB::table('modules')->insert([
                'name' => $module['name'],
                'description' => $module['description'],
                'status' => 2,
                'created_at' => DB::raw('NOW()'),
                'updated_at' => DB::raw('NOW()')
            ]);
            $moduleMap[$module['key']] = DB::getPdo()->lastInsertId();
        }

        $superAdminRoleId = DB::table('roles')->where('name', 'superAdmin')->value('id');

        if ($superAdminRoleId) {
            // Generate permissions
            $permissionIds = [];

            // Generate standard CRUD permissions for all modules
            $crudOperations = [
                'view' => 'Xem',
                'create' => 'Thêm',
                'update' => 'Sửa',
                'delete' => 'Xóa'
            ];

            foreach ($modules as $module) {
                $moduleKey = $module['key'];
                $moduleId = $moduleMap[$moduleKey];
                $moduleViName = $moduleTranslations[$moduleKey];

                foreach ($crudOperations as $operation => $label) {
                    // Format Vietnamese permission title
                    $title = "$label $moduleViName";

                    // Permission name stays the same in English camelCase
                    $name = $operation . ucfirst($moduleKey);

                    DB::table('permissions')->insert([
                        'title' => $title,
                        'name' => $name,
                        'guard_name' => 'admin',
                        'module_id' => $moduleId,
                        'created_at' => DB::raw('NOW()'),
                        'updated_at' => DB::raw('NOW()')
                    ]);

                    $permissionIds[] = DB::getPdo()->lastInsertId();
                }
            }

            // Gán role_has_permissions cho Super Admin
            foreach ($permissionIds as $permissionId) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $permissionId,
                    'role_id' => $superAdminRoleId
                ]);
            }

            // Gán model_has_permissions cho Super Admin (assuming admin with ID 1)
            foreach ($permissionIds as $permissionId) {
                DB::table('model_has_permissions')->insert([
                    'permission_id' => $permissionId,
                    'model_type' => 'App\Models\Admin', // Adjust if your Admin model is in a different namespace
                    'model_id' => 1
                ]);
            }
        }
    }
}
