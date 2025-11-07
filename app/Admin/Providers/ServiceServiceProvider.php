<?php

namespace App\Admin\Providers;

use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    protected $services = [
        'App\Admin\Services\CustomerCategory\CustomerCategoryServiceInterface' => 'App\Admin\Services\CustomerCategory\CustomerCategoryService',
        'App\Admin\Services\Customer\CustomerServiceInterface' => 'App\Admin\Services\Customer\CustomerService',
        'App\Admin\Services\Module\ModuleServiceInterface' => 'App\Admin\Services\Module\ModuleService',
        'App\Admin\Services\Permission\PermissionServiceInterface' => 'App\Admin\Services\Permission\PermissionService',
        'App\Admin\Services\Role\RoleServiceInterface' => 'App\Admin\Services\Role\RoleService',
        'App\Admin\Services\Admin\AdminServiceInterface' => 'App\Admin\Services\Admin\AdminService',
        'App\Admin\Services\User\UserServiceInterface' => 'App\Admin\Services\User\UserService',
        'App\Admin\Services\Slider\SliderServiceInterface' => 'App\Admin\Services\Slider\SliderService',
        'App\Admin\Services\Slider\SliderItemServiceInterface' => 'App\Admin\Services\Slider\SliderItemService',
        'App\Admin\Services\Post\PostServiceInterface' => 'App\Admin\Services\Post\PostService',
        'App\Admin\Services\PostCategory\PostCategoryServiceInterface' => 'App\Admin\Services\PostCategory\PostCategoryService',
        'App\Admin\Services\Novel\NovelServiceInterface' => 'App\Admin\Services\Novel\NovelService',
        'App\Admin\Services\NovelChapter\NovelChapterServiceInterface' => 'App\Admin\Services\NovelChapter\NovelChapterService',
        'App\Admin\Services\NovelCategory\NovelCategoryServiceInterface' => 'App\Admin\Services\NovelCategory\NovelCategoryService',
        'App\Admin\Services\CustomerAddress\CustomerAddressServiceInterface' => 'App\Admin\Services\CustomerAddress\CustomerAddressService',
        'App\Admin\Services\Notification\NotificationServiceInterface' => 'App\Admin\Services\Notification\NotificationService',
        'App\Admin\Services\Department\DepartmentServiceInterface' => 'App\Admin\Services\Department\DepartmentService',
        'App\Admin\Services\Position\PositionServiceInterface' => 'App\Admin\Services\Position\PositionService',
        'App\Admin\Services\Brand\BrandServiceInterface' => 'App\Admin\Services\Brand\BrandService',
        'App\Admin\Services\VehicleType\VehicleTypeServiceInterface' => 'App\Admin\Services\VehicleType\VehicleTypeService',
        'App\Admin\Services\Vehicle\VehicleServiceInterface' => 'App\Admin\Services\Vehicle\VehicleService',
        'App\Admin\Services\Province\ProvinceServiceInterface' => 'App\Admin\Services\Province\ProvinceService',
        'App\Admin\Services\Ward\WardServiceInterface' => 'App\Admin\Services\Ward\WardService',
        'App\Admin\Services\VehicleBox\VehicleBoxServiceInterface' => 'App\Admin\Services\VehicleBox\VehicleBoxService',
        'App\Admin\Services\Employee\EmployeeServiceInterface' => 'App\Admin\Services\Employee\EmployeeService',
        'App\Admin\Services\Supplier\SupplierServiceInterface' => 'App\Admin\Services\Supplier\SupplierService',
        'App\Admin\Services\Unit\UnitServiceInterface' => 'App\Admin\Services\Unit\UnitService',
        'App\Admin\Services\MaterialCategory\MaterialCategoryServiceInterface' => 'App\Admin\Services\MaterialCategory\MaterialCategoryService',
        'App\Admin\Services\Material\MaterialServiceInterface' => 'App\Admin\Services\Material\MaterialService',
        'App\Admin\Services\MaterialTransaction\MaterialTransactionServiceInterface' => 'App\Admin\Services\MaterialTransaction\MaterialTransactionService',
        'App\Admin\Services\Service\ServiceServiceInterface' => 'App\Admin\Services\Service\ServiceService',
        'App\Admin\Services\ServiceRequest\ServiceRequestServiceInterface' => 'App\Admin\Services\ServiceRequest\ServiceRequestService',
        'App\Admin\Services\MaintenanceOrder\MaintenanceOrderServiceInterface' => 'App\Admin\Services\MaintenanceOrder\MaintenanceOrderService',
        'App\Admin\Services\RepairOrder\RepairOrderServiceInterface' => 'App\Admin\Services\RepairOrder\RepairOrderService',
        'App\Admin\Services\WarrantyOrder\WarrantyOrderServiceInterface' => 'App\Admin\Services\WarrantyOrder\WarrantyOrderService',
        'App\Admin\Services\Order\OrderServiceInterface' => 'App\Admin\Services\Order\OrderService',
        'App\Admin\Services\AssignmentHistory\AssignmentHistoryServiceInterface' => 'App\Admin\Services\AssignmentHistory\AssignmentHistoryService',
        'App\Admin\Services\Faq\FaqServiceInterface' => 'App\Admin\Services\Faq\FaqService',
        'App\Admin\Services\OrderTask\OrderTaskServiceInterface' => 'App\Admin\Services\OrderTask\OrderTaskService',
        'App\Admin\Services\Review\ReviewServiceInterface' => 'App\Admin\Services\Review\ReviewService',
        'App\Admin\Services\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaServiceInterface' => 'App\Admin\Services\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaService',
    ];
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
        foreach ($this->services as $interface => $implement) {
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
