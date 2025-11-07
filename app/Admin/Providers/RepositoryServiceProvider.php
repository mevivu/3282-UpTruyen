<?php

namespace App\Admin\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    protected $repositories = [
        'App\Admin\Repositories\CustomerCategory\CustomerCategoryRepositoryInterface' => 'App\Admin\Repositories\CustomerCategory\CustomerCategoryRepository',
        'App\Admin\Repositories\Customer\CustomerRepositoryInterface' => 'App\Admin\Repositories\Customer\CustomerRepository',
        'App\Admin\Repositories\Module\ModuleRepositoryInterface' => 'App\Admin\Repositories\Module\ModuleRepository',
        'App\Admin\Repositories\Permission\PermissionRepositoryInterface' => 'App\Admin\Repositories\Permission\PermissionRepository',
        'App\Admin\Repositories\Role\RoleRepositoryInterface' => 'App\Admin\Repositories\Role\RoleRepository',
        'App\Admin\Repositories\Admin\AdminRepositoryInterface' => 'App\Admin\Repositories\Admin\AdminRepository',
        'App\Admin\Repositories\Slider\SliderRepositoryInterface' => 'App\Admin\Repositories\Slider\SliderRepository',
        'App\Admin\Repositories\Slider\SliderItemRepositoryInterface' => 'App\Admin\Repositories\Slider\SliderItemRepository',
        'App\Admin\Repositories\Setting\SettingRepositoryInterface' => 'App\Admin\Repositories\Setting\SettingRepository',
        'App\Admin\Repositories\Post\PostRepositoryInterface' => 'App\Admin\Repositories\Post\PostRepository',
        'App\Admin\Repositories\PostCategory\PostCategoryRepositoryInterface' => 'App\Admin\Repositories\PostCategory\PostCategoryRepository',
        'App\Admin\Repositories\Novel\NovelRepositoryInterface' => 'App\Admin\Repositories\Novel\NovelRepository',
        'App\Admin\Repositories\NovelChapter\NovelChapterRepositoryInterface' => 'App\Admin\Repositories\NovelChapter\NovelChapterRepository',
        'App\Admin\Repositories\NovelCategory\NovelCategoryRepositoryInterface' => 'App\Admin\Repositories\NovelCategory\NovelCategoryRepository',
        'App\Admin\Repositories\CustomerAddress\CustomerAddressRepositoryInterface' => 'App\Admin\Repositories\CustomerAddress\CustomerAddressRepository',
        'App\Admin\Repositories\Notification\NotificationRepositoryInterface' => 'App\Admin\Repositories\Notification\NotificationRepository',
        'App\Admin\Repositories\Department\DepartmentRepositoryInterface' => 'App\Admin\Repositories\Department\DepartmentRepository',
        'App\Admin\Repositories\Position\PositionRepositoryInterface' => 'App\Admin\Repositories\Position\PositionRepository',
        'App\Admin\Repositories\Brand\BrandRepositoryInterface' => 'App\Admin\Repositories\Brand\BrandRepository',
        'App\Admin\Repositories\VehicleType\VehicleTypeRepositoryInterface' => 'App\Admin\Repositories\VehicleType\VehicleTypeRepository',
        'App\Admin\Repositories\Vehicle\VehicleRepositoryInterface' => 'App\Admin\Repositories\Vehicle\VehicleRepository',
        'App\Admin\Repositories\Province\ProvinceRepositoryInterface' => 'App\Admin\Repositories\Province\ProvinceRepository',
        'App\Admin\Repositories\Ward\WardRepositoryInterface' => 'App\Admin\Repositories\Ward\WardRepository',
        'App\Admin\Repositories\VehicleBox\VehicleBoxRepositoryInterface' => 'App\Admin\Repositories\VehicleBox\VehicleBoxRepository',
        'App\Admin\Repositories\Employee\EmployeeRepositoryInterface' => 'App\Admin\Repositories\Employee\EmployeeRepository',
        'App\Admin\Repositories\Supplier\SupplierRepositoryInterface' => 'App\Admin\Repositories\Supplier\SupplierRepository',
        'App\Admin\Repositories\Unit\UnitRepositoryInterface' => 'App\Admin\Repositories\Unit\UnitRepository',
        'App\Admin\Repositories\MaterialCategory\MaterialCategoryRepositoryInterface' => 'App\Admin\Repositories\MaterialCategory\MaterialCategoryRepository',
        'App\Admin\Repositories\Material\MaterialRepositoryInterface' => 'App\Admin\Repositories\Material\MaterialRepository',
        'App\Admin\Repositories\MaterialTransaction\MaterialTransactionRepositoryInterface' => 'App\Admin\Repositories\MaterialTransaction\MaterialTransactionRepository',
        'App\Admin\Repositories\MaterialTransactionItem\MaterialTransactionItemRepositoryInterface' => 'App\Admin\Repositories\MaterialTransactionItem\MaterialTransactionItemRepository',
        'App\Admin\Repositories\Service\ServiceRepositoryInterface' => 'App\Admin\Repositories\Service\ServiceRepository',
        'App\Admin\Repositories\ServiceRequest\ServiceRequestRepositoryInterface' => 'App\Admin\Repositories\ServiceRequest\ServiceRequestRepository',
        'App\Admin\Repositories\MaintenanceOrder\MaintenanceOrderRepositoryInterface' => 'App\Admin\Repositories\MaintenanceOrder\MaintenanceOrderRepository',
        'App\Admin\Repositories\MaintenanceOrderItem\MaintenanceOrderItemRepositoryInterface' => 'App\Admin\Repositories\MaintenanceOrderItem\MaintenanceOrderItemRepository',
        'App\Admin\Repositories\RepairOrder\RepairOrderRepositoryInterface' => 'App\Admin\Repositories\RepairOrder\RepairOrderRepository',
        'App\Admin\Repositories\WarrantyOrder\WarrantyOrderRepositoryInterface' => 'App\Admin\Repositories\WarrantyOrder\WarrantyOrderRepository',
        'App\Admin\Repositories\Order\OrderRepositoryInterface' => 'App\Admin\Repositories\Order\OrderRepository',
        'App\Repositories\Employee\EmployeeRepositoryInterface' => 'App\Repositories\Employee\EmployeeRepository',
        'App\Admin\Repositories\AssignmentHistory\AssignmentHistoryRepositoryInterface' => 'App\Admin\Repositories\AssignmentHistory\AssignmentHistoryRepository',
        'App\Admin\Repositories\Faq\FaqRepositoryInterface' => 'App\Admin\Repositories\Faq\FaqRepository',
        'App\Admin\Repositories\RepairOrderItem\RepairOrderItemRepositoryInterface' => 'App\Admin\Repositories\RepairOrderItem\RepairOrderItemRepository',
        'App\Admin\Repositories\WarrantyOrderItem\WarrantyOrderItemRepositoryInterface' => 'App\Admin\Repositories\WarrantyOrderItem\WarrantyOrderItemRepository',
        'App\Admin\Repositories\OrderTask\OrderTaskRepositoryInterface' => 'App\Admin\Repositories\OrderTask\OrderTaskRepository',
        'App\Admin\Repositories\Review\ReviewRepositoryInterface' => 'App\Admin\Repositories\Review\ReviewRepository',
        'App\Admin\Repositories\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaRepositoryInterface' => 'App\Admin\Repositories\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaRepository',
    ];
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
        foreach ($this->repositories as $interface => $implement) {
            $this->app->singleton($interface, $implement);
        }
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
