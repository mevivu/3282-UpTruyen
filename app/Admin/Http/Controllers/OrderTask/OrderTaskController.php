<?php

namespace App\Admin\Http\Controllers\OrderTask;

use App\Admin\DataTables\OrderTask\OrderTaskDataTable;
use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\OrderTask\OrderTaskRequest;
use App\Admin\Repositories\OrderTask\OrderTaskRepositoryInterface;
use App\Enums\TaskStatus;
use App\Admin\Services\OrderTask\OrderTaskServiceInterface;

class OrderTaskController extends Controller
{
    public function __construct(
        OrderTaskRepositoryInterface $repository,
        OrderTaskServiceInterface $service,
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.order_task.index',
            'edit' => 'admin.order_task.edit',
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.order_task.index',
            'edit' => 'admin.order_task.edit',
        ];
    }

    public function index(OrderTaskDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách công việc')),
        ]);
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        $currentUser = auth('admin')->user();

        // Nếu là superAdmin thì cho phép truy cập
        if ($currentUser && !isSuperAdmin()) {
            $currentUserRoles = $currentUser->roles->pluck('name')->toArray();

            // Kiểm tra nếu là các role trưởng phòng
            $managerRoles = [
                'businessManager' => 'business',
                'productionManager' => 'production',
                'warehouseManager' => 'warehouse',
                'procurementManager' => 'procurement',
                'accountingManager' => 'accounting',
                'rdManager' => 'rd'
            ];

            $isManager = false;
            foreach ($managerRoles as $managerRole => $departmentCode) {
                if (in_array($managerRole, $currentUserRoles)) {
                    // Trưởng phòng chỉ được xem task của phòng mình
                    if ($instance->role_name !== $departmentCode) {
                        abort(403);
                    }
                    $isManager = true;
                    break;
                }
            }

            // Nếu không phải trưởng phòng thì là staff, chỉ xem task của mình
            if (!$isManager && $instance->admin_id != $currentUser->id) {
                abort(403);
            }
        }

        $admins = [];

        // Chỉ lấy danh sách nhân viên khi là manager
        if (isManager()) {
            $currentUser = auth('admin')->user();
            $currentUserRoles = $currentUser->roles->pluck('name')->toArray();

            // Map từng role manager với role staff tương ứng
            $roleMapping = [
                'businessManager' => ['businessStaff'],
                'productionManager' => ['productionStaff'],
                'warehouseManager' => ['warehouseStaff'],
                'procurementManager' => ['procurementStaff'],
                'accountingManager' => ['accountingStaff'],
                'rdManager' => ['rdStaff'],
                'businessAdmin' => ['businessStaff', 'businessManager']
            ];

            $allowedRoles = [];
            foreach ($roleMapping as $managerRole => $staffRoles) {
                if (in_array($managerRole, $currentUserRoles)) {
                    $allowedRoles = array_merge($allowedRoles, $staffRoles);
                }
            }

            if (!empty($allowedRoles)) {
                $admins = getAdminByRole($allowedRoles);
            }
        }

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('Danh sách công việc'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'status' => TaskStatus::asSelectArray(),
                'admins' => $admins,
            ]
        );
    }

    public function store(OrderTaskRequest $request)
    {
        return $this->handleUpdateResponse($request, function ($request) {
            return $this->service->store($request);
        });
    }

    public function update(OrderTaskRequest $request)
    {
        return $this->handleUpdateResponse($request, function ($request) {
            return $this->service->update($request);
        });
    }
}
