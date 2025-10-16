<?php

namespace App\Admin\DataTables\OrderTask;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\OrderTask\OrderTaskRepositoryInterface;
use App\Enums\TaskStatus;

class OrderTaskDataTable extends BaseDataTable
{
    protected $nameTable = 'taskTable';
    protected array $actions = ['reset', 'reload'];

    public function __construct(
        OrderTaskRepositoryInterface $repository
    ) {
        parent::__construct();
        $this->repository = $repository;
    }

    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.order_task.datatable.action',
            'status' => 'admin.order_task.datatable.status',
            'department' => 'admin.order_task.datatable.department',
        ];
    }

    public function setColumnSearch(): void
    {
        $this->columnAllSearch = [0, 1, 2];
        $this->columnSearchSelect = [
            [
                'column' => 1,
                'data' => [
                    'business' => 'Kinh doanh',
                    'production' => 'Sản xuất',
                    'procurement' => 'R&D',
                    'accounting' => 'Kế toán',
                    'rd' => 'R&D',
                    'hr' => 'Nhân sự '
                ],
            ],
            [
                'column' => 2,
                'data' => TaskStatus::asSelectArray(),
            ],
        ];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], []);

        $currentUser = auth('admin')->user();

        // Nếu là superAdmin thì thấy hết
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
                    // Trưởng phòng thì nhìn các task theo role_name
                    $query->where('role_name', $departmentCode);
                    $isManager = true;
                    break;
                }
            }

            // Nếu không phải trưởng phòng thì là staff, chỉ xem task của mình
            if (!$isManager) {
                $query->where('admin_id', $currentUser->id);
            }
        }

        return $query;
    }

    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.order_task', []);
    }

    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'status' => $this->view['status'],
            'department' => $this->view['department'],
        ];
    }

    protected function setCustomAddColumns(): void
    {
        $this->customAddColumns = [
            'action' => $this->view['action'],
        ];
    }

    protected function setCustomRawColumns(): void
    {
        $this->customRawColumns = ['title', 'employee_note', 'action', 'status', 'department'];
    }

    public function setCustomFilterColumns(): void {}
}
