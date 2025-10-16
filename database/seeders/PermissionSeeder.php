<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Tắt kiểm tra khóa ngoại
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Danh sách các bảng cần xóa dữ liệu
        $tables = ['role_has_permissions', 'permissions', 'roles', 'modules'];

        // Xóa toàn bộ dữ liệu trong các bảng
        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }

        // Bật lại kiểm tra khóa ngoại
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Tạo các vai trò (roles)
        DB::table('roles')->insert([
            'id' => 1,
            'title' => 'Super Admin',
            'name' => 'superAdmin',
            'guard_name' => 'admin',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);
        DB::table('roles')->insert([
            'id' => 2,
            'title' => 'Admin Kinh Doanh',
            'name' => 'businessAdmin',
            'guard_name' => 'employee',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);
        DB::table('roles')->insert([
            'id' => 3,
            'title' => 'Trưởng phòng kinh doanh',
            'name' => 'businessManager',
            'guard_name' => 'employee',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);
        DB::table('roles')->insert([
            'id' => 4,
            'title' => 'Nhân viên kinh doanh',
            'name' => 'businessStaff',
            'guard_name' => 'employee',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);
        DB::table('roles')->insert([
            'id' => 5,
            'title' => 'Nhân viên sản xuất',
            'name' => 'production',
            'guard_name' => 'employee',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);
        DB::table('roles')->insert([
            'id' => 6,
            'title' => 'Nhân viên kho',
            'name' => 'warehouse',
            'guard_name' => 'employee',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);
        DB::table('roles')->insert([
            'id' => 7,
            'title' => 'Nhân viên R&D',
            'name' => 'rnd',
            'guard_name' => 'employee',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);
        DB::table('roles')->insert([
            'id' => 8,
            'title' => 'Nhân viên kế toán',
            'name' => 'accounting',
            'guard_name' => 'employee',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);
        DB::table('roles')->insert([
            'id' => 9,
            'title' => 'Khách hàng',
            'name' => 'customer',
            'guard_name' => 'customer',
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);

        // Permission không thuộc module nào
        DB::table('permissions')->insert([
            'title' => 'Đọc tài liệu API',
            'name' => 'readAPIDoc',
            'guard_name' => 'admin',
            'module_id' => null,
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);

        DB::table('permissions')->insert([
            'title' => 'Cài đặt Chung',
            'name' => 'settingGeneral',
            'guard_name' => 'admin',
            'module_id' => null,
            'created_at' => DB::raw('NOW()'),
            'updated_at' => DB::raw('NOW()')
        ]);

        // Define modules and their permissions based on the second provided code
        $modules = [
            ['name' => 'QL Bài viết', 'description' => '<p>QL các Bài viết trong hệ thống</p>', 'key' => 'Post'],
            ['name' => 'QL Danh mục Bài viết', 'description' => '<p>QL Danh mục Bài viết</p>', 'key' => 'PostCategory'],
            ['name' => 'QL Vai trò', 'description' => '<p>QL Vai trò</p>', 'key' => 'Role'],
            ['name' => 'QL Admin', 'description' => '<p>QL Admin</p>', 'key' => 'Admin'],
            ['name' => 'QL Khách hàng', 'description' => '<p>QL Khách hàng</p>', 'key' => 'Customer'],
            ['name' => 'QL Loại Khách hàng', 'description' => '<p>QL Loại Khách hàng</p>', 'key' => 'CustomerCategory'],
            ['name' => 'QL Slider', 'description' => '<p>QL Slider các hình ảnh chạy qua lại ở trang Web bên ngoài</p>', 'key' => 'Slider'],
            ['name' => 'QL Slider items', 'description' => '<p>QL các Hình ảnh bên trong một Slider</p>', 'key' => 'SliderItem'],
            ['name' => 'QL Doanh nghiệp', 'description' => '<p>QL các thông tin Doanh nghiệp của hệ thống</p>', 'key' => 'Business'],
            ['name' => 'QL Thương hiệu', 'description' => '<p>QL Thương hiệu</p>', 'key' => 'Brand'],
            ['name' => 'QL Loại phương tiện', 'description' => '<p>QL Loại phương tiện</p>', 'key' => 'VehicleType'],
            ['name' => 'QL Xe', 'description' => '<p>QL Xe</p>', 'key' => 'Vehicle'],
            ['name' => 'QL Phòng ban', 'description' => '<p>QL Phòng ban</p>', 'key' => 'Department'],
            ['name' => 'QL Nhân viên', 'description' => '<p>QL Nhân viên</p>', 'key' => 'Employee'],
            ['name' => 'QL Đơn hàng', 'description' => '<p>QL Đơn hàng</p>', 'key' => 'Order'],
            ['name' => 'QL Giao dịch Khách hàng', 'description' => '<p>QL Giao dịch Khách hàng</p>', 'key' => 'CustomerTransaction'],
            ['name' => 'QL Giao dịch Nhân viên', 'description' => '<p>QL Giao dịch Nhân viên</p>', 'key' => 'EmployeeTransaction'],
            ['name' => 'QL Giao dịch Doanh nghiệp', 'description' => '<p>QL Giao dịch Doanh nghiệp</p>', 'key' => 'BusinessTransaction'],
            ['name' => 'QL Loại nhà hàng', 'description' => '<p>QL Loại nhà hàng</p>', 'key' => 'RestaurantType'],
            ['name' => 'QL Nhà hàng', 'description' => '<p>QL Nhà hàng</p>', 'key' => 'Restaurant'],
            ['name' => 'QL Người dùng nhà hàng', 'description' => '<p>QL Người dùng nhà hàng</p>', 'key' => 'RestaurantUser'],
            ['name' => 'QL Menu món', 'description' => '<p>QL Menu món</p>', 'key' => 'Menu'],
            ['name' => 'QL Món', 'description' => '<p>QL Món</p>', 'key' => 'Food'],
            ['name' => 'QL Địa chỉ', 'description' => '<p>QL Địa chỉ</p>', 'key' => 'Address'],
            ['name' => 'QL Vấn đề', 'description' => '<p>QL Vấn đề</p>', 'key' => 'Problem'],
            ['name' => 'QL Báo giá', 'description' => '<p>QL Báo giá</p>', 'key' => 'OrderPriceInquiry'],
            ['name' => 'QL Đánh giá', 'description' => '<p>QL Đánh giá</p>', 'key' => 'Review'],
            ['name' => 'QL Thông báo', 'description' => '<p>QL Thông báo</p>', 'key' => 'Notification'],
            ['name' => 'QL Mẫu đánh giá', 'description' => '<p>QL Mẫu đánh giá</p>', 'key' => 'ReviewTemplate'],
        ];

        // Vietnamese translations for module names
        $moduleTranslations = [
            'Post' => 'Bài viết',
            'PostCategory' => 'Danh mục bài viết',
            'Role' => 'Vai trò',
            'Admin' => 'Admin',
            'CustomerCategory' => 'Loại khách hàng',
            'Customer' => 'Khách hàng',
            'Slider' => 'Slider',
            'SliderItem' => 'Slider Item',
            'Business' => 'Doanh nghiệp',
            'Brand' => 'Thương hiệu',
            'VehicleType' => 'Loại phương tiện',
            'Vehicle' => 'Xe',
            'Department' => 'Phòng ban',
            'Employee' => 'Nhân viên',
            'Order' => 'Đơn hàng',
            'CustomerTransaction' => 'Giao dịch Khách hàng',
            'EmployeeTransaction' => 'Giao dịch Nhân viên',
            'BusinessTransaction' => 'Giao dịch Doanh nghiệp',
            'RestaurantType' => 'Loại nhà hàng',
            'Restaurant' => 'Nhà hàng',
            'RestaurantUser' => 'Người dùng nhà hàng',
            'Menu' => 'Menu món',
            'Food' => 'Món',
            'Address' => 'Địa chỉ',
            'Problem' => 'Vấn đề',
            'OrderPriceInquiry' => 'Báo giá',
            'Review' => 'Đánh giá',
            'Notification' => 'Thông báo',
            'ReviewTemplate' => 'Mẫu đánh giá',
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
                    'model_type' => 'AppModelsAdmin', // Adjust if your Admin model is in a different namespace
                    'model_id' => 1
                ]);
            }
        }
    }
}
