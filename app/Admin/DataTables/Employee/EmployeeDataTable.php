<?php

namespace App\Admin\DataTables\Employee;

use App\Admin\DataTables\BaseDataTable;
use App\Admin\Repositories\Employee\EmployeeRepositoryInterface;
use App\Enums\Admin\Gender;
use App\Admin\Repositories\Department\DepartmentRepositoryInterface;

class EmployeeDataTable extends BaseDataTable
{
    protected $nameTable = 'employeeTable';
    protected $departmentRepository;

    protected array $actions = ['reset', 'reload'];

    public function __construct(
        EmployeeRepositoryInterface $repository,
        DepartmentRepositoryInterface $departmentRepository
    ) {
        parent::__construct();

        $this->repository = $repository;
        $this->departmentRepository = $departmentRepository;
    }


    public function setView(): void
    {
        $this->view = [
            'action' => 'admin.employee.datatable.action',
            'role' => 'admin.employee.datatable.role',
            'avatar' => 'admin.employee.datatable.avatar',
        ];
    }

    public function setColumnSearch(): void
    {

        $this->columnAllSearch = [1, 2, 3, 4, 5, 6, 7];

        $this->columnSearchSelect = [
            [
                'column' => 5,
                'data' => Gender::asSelectArray(),
            ]
        ];

        $this->columnSearchDate = [6];
    }

    public function query()
    {
        $query = $this->repository->getByQueryBuilder([], ['roles'])->whereHas('roles', function ($query) {
            $query->whereIn('name', getEmployeeRoles()->pluck('name')->toArray());
        })->where('id', '!=', auth('admin')->id());

        // Filter by department if department_id is provided
        if ($this->department_id) {
            $department = $this->departmentRepository->findOrFail($this->department_id);

            // Get staff roles and manager role for this department
            $allowedRoles = [$department->code];
            if ($department->manager_code) {
                $allowedRoles[] = $department->manager_code;
            }

            $query->whereHas('roles', function ($subQuery) use ($allowedRoles) {
                $subQuery->whereIn('name', $allowedRoles);
            });
        } else {
            // Original permission logic when not filtering by department
            $currentUser = auth('admin')->user();
            if ($currentUser && !isSuperAdmin()) {
                $currentUserRoles = $currentUser->roles->pluck('name')->toArray();

                // Kiểm tra nếu là các role trưởng phòng
                $managerRoles = [
                    'businessManager' => ['businessStaff'],
                    'productionManager' => ['production'],
                    'warehouseManager' => ['warehouseStaff'],
                    'procurementManager' => ['procurement'],
                    'accountingManager' => ['accounting'],
                    'rdManager' => ['rd']
                ];

                foreach ($managerRoles as $managerRole => $staffRoles) {
                    if (in_array($managerRole, $currentUserRoles)) {
                        // Lấy nhân viên của phòng tương ứng + chính trưởng phòng đó
                        $allowedRoles = array_merge($staffRoles, [$managerRole]);
                        $query->whereHas('roles', function ($subQuery) use ($allowedRoles) {
                            $subQuery->whereIn('name', $allowedRoles);
                        });
                        break;
                    }
                }
            }
        }

        return $query;
    }


    protected function setCustomColumns(): void
    {
        $this->customColumns = config('datatables_columns.employee');
    }


    protected function setCustomEditColumns(): void
    {
        $this->customEditColumns = [
            'role' => $this->view['role'],
            'avatar' => $this->view['avatar'],
            'gender' => '{{ App\Enums\Admin\Gender::getDescription($gender) }}',
            'birthday' => '{{ format_date($birthday) }}',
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
        $this->customRawColumns = ['action', 'role', 'avatar', 'gender', 'birthday'];
    }

    public function setCustomFilterColumns(): void
    {
        $this->customFilterColumns = [
            'role' => function ($query, $keyword) {
                $query->whereHas('roles', function ($query) use ($keyword) {
                    $query->where("title", 'like', '%' . $keyword . '%');
                });
            },
        ];
    }
}
