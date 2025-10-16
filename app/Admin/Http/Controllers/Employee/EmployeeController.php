<?php

namespace App\Admin\Http\Controllers\Employee;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Employee\EmployeeRequest;
use App\Admin\Repositories\Employee\EmployeeRepositoryInterface;
use App\Admin\Services\Employee\EmployeeServiceInterface;
use App\Admin\DataTables\Employee\EmployeeDataTable;
use App\Enums\Admin\Gender;
use App\Models\EmployeeAppraisal;

class EmployeeController extends Controller
{
    public function __construct(
        EmployeeRepositoryInterface $repository,
        EmployeeServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.employee.index',
            'create' => 'admin.employee.create',
            'edit' => 'admin.employee.edit',
            'appraisal' => 'admin.employee.appraisal'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.employee.index',
            'create' => 'admin.employee.create',
            'edit' => 'admin.employee.edit',
            'delete' => 'admin.employee.delete',
            'appraisal' => 'admin.employee.appraisal'
        ];
    }
    public function index(EmployeeDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách nhân viên')),
            'list' => __('Danh sách nhân viên'),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('Danh sách nhân viên'), route($this->route['index']))->add(__('add')),
            [
                'roles' => getEmployeeRoles(),
                'gender' => Gender::asSelectArray()
            ]
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);
        if ($instance->id == auth('admin')->id()) {
            abort(403);
        }

        // Kiểm tra quyền truy cập tương tự như trong DataTable
        $currentUser = auth('admin')->user();
        if ($currentUser && !isSuperAdmin()) {
            $currentUserRoles = $currentUser->roles->pluck('name')->toArray();

            // Kiểm tra nếu là các role trưởng phòng
            $managerRoles = [
                'businessManager' => ['businessStaff'],
                'productionManager' => ['productionStaff'],
                'warehouseManager' => ['warehouseStaff'],
                'procurementManager' => ['procurementStaff'],
                'accountingManager' => ['accountingStaff'],
                'rdManager' => ['rdStaff']
            ];

            $hasAccess = false;
            foreach ($managerRoles as $managerRole => $staffRoles) {
                if (in_array($managerRole, $currentUserRoles)) {
                    // Kiểm tra xem nhân viên có thuộc phòng quản lý không
                    $allowedRoles = array_merge($staffRoles, [$managerRole]);
                    $instanceRoles = $instance->roles->pluck('name')->toArray();

                    if (array_intersect($instanceRoles, $allowedRoles)) {
                        $hasAccess = true;
                        break;
                    }
                }
            }

            if (!$hasAccess) {
                abort(403);
            }
        }

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('Danh sách nhân viên'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'roles' => getEmployeeRoles(),
                'gender' => Gender::asSelectArray()
            ]
        );
    }

    public function store(EmployeeRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(EmployeeRequest $request)
    {
        return $this->handleUpdateResponse($request, function ($request) {
            return $this->service->update($request);
        });
    }

    public function delete($id)
    {
        return $this->handleDeleteResponse($id, function ($id) {
            return $this->service->delete($id);
        }, $this->route['index']);
    }

    public function appraisal($id)
    {
        $instance = $this->repository->findOrFail($id);
        $currentUser = auth('admin')->user();

        // Kiểm tra quyền truy cập
        if (!isSuperAdmin()) {
            // Kiểm tra nếu là chính họ
            if ($currentUser->id != $instance->id) {
                // Nếu không phải chính họ, kiểm tra xem có phải trưởng phòng không
                $currentUserRoles = $currentUser->roles->pluck('name')->toArray();

                $managerRoles = [
                    'businessManager' => ['businessStaff'],
                    'productionManager' => ['productionStaff'],
                    'warehouseManager' => ['warehouseStaff'],
                    'procurementManager' => ['procurementStaff'],
                    'accountingManager' => ['accountingStaff'],
                    'rdManager' => ['rdStaff']
                ];

                $hasAccess = false;
                foreach ($managerRoles as $managerRole => $staffRoles) {
                    if (in_array($managerRole, $currentUserRoles)) {
                        // Kiểm tra xem nhân viên có thuộc phòng quản lý không
                        $allowedRoles = array_merge($staffRoles, [$managerRole]);
                        $instanceRoles = $instance->roles->pluck('name')->toArray();

                        if (array_intersect($instanceRoles, $allowedRoles)) {
                            $hasAccess = true;
                            break;
                        }
                    }
                }

                if (!$hasAccess) {
                    abort(403);
                }
            }
        }

        // Lấy period hiện tại (tháng-năm)
        $currentPeriod = now()->format('m-Y');

        // Nếu là chính nhân viên đó
        if ($currentUser->id == $instance->id) {
            // Tạo hoặc lấy record appraisal cho period hiện tại
            $appraisal = EmployeeAppraisal::firstOrCreate(
                [
                    'admin_id' => $instance->id,
                    'period' => $currentPeriod
                ],
                [
                    'employee_name' => $instance->fullname,
                    'position' => $instance->position ?? '',
                    'department' => $instance->department ?? '',
                    'self_scores' => json_encode([]),
                    'ktt_scores' => json_encode([]),
                    'totals_self' => json_encode([]),
                    'totals_ktt' => json_encode([])
                ]
            );

            return view($this->view['appraisal'], [
                'instance' => $instance,
                'appraisal' => $appraisal,
                'currentPeriod' => $currentPeriod,
            ]);
        } else {
            // Nếu không phải chính nhân viên đó (trưởng phòng hoặc admin)
            // Phải có record mới hiển thị, nếu không thì 404
            $appraisal = EmployeeAppraisal::where('admin_id', $instance->id)
                ->where('period', $currentPeriod)
                ->first();

            if (!$appraisal) {
                abort(404);
            }

            return view($this->view['appraisal'], [
                'instance' => $instance,
                'appraisal' => $appraisal,
                'currentPeriod' => $currentPeriod,
            ]);
        }
    }

    public function saveAppraisal($id)
    {
        $instance = $this->repository->findOrFail($id);
        $currentUser = auth('admin')->user();

        // Quyền truy cập giống với trang appraisal
        if (!isSuperAdmin()) {
            if ($currentUser->id != $instance->id) {
                $currentUserRoles = $currentUser->roles->pluck('name')->toArray();
                $managerRoles = [
                    'businessManager' => ['businessStaff'],
                    'productionManager' => ['productionStaff'],
                    'warehouseManager' => ['warehouseStaff'],
                    'procurementManager' => ['procurementStaff'],
                    'accountingManager' => ['accountingStaff'],
                    'rdManager' => ['rdStaff']
                ];
                $hasAccess = false;
                foreach ($managerRoles as $managerRole => $staffRoles) {
                    if (in_array($managerRole, $currentUserRoles)) {
                        $allowedRoles = array_merge($staffRoles, [$managerRole]);
                        $instanceRoles = $instance->roles->pluck('name')->toArray();
                        if (array_intersect($instanceRoles, $allowedRoles)) {
                            $hasAccess = true;
                            break;
                        }
                    }
                }
                if (!$hasAccess) {
                    abort(403);
                }
            }
        }

        $period = now()->format('m-Y');

        $appraisal = EmployeeAppraisal::firstOrCreate(
            [
                'admin_id' => $instance->id,
                'period' => $period
            ],
            [
                'employee_name' => $instance->fullname,
                'position' => $instance->position ?? '',
                'department' => $instance->department ?? ''
            ]
        );

        $data = request()->all();

        // Thu thập điểm tự đánh giá và KTT từ các input theo name
        $selfScores = [];
        $kttScores = [];
        foreach ($data as $key => $value) {
            if (is_string($key)) {
                if (strpos($key, 'self_') === 0) {
                    $selfScores[$key] = is_null($value) || $value === '' ? null : (float) $value;
                } elseif (strpos($key, 'ktt_') === 0) {
                    $kttScores[$key] = is_null($value) || $value === '' ? null : (float) $value;
                }
            }
        }

        // Totals
        $totalsSelf = (array) data_get($data, 'totals.self', []);
        $totalsKtt = (array) data_get($data, 'totals.ktt', []);

        // Text fields with role-based write permissions
        $userRoles = $currentUser ? $currentUser->roles->pluck('name')->toArray() : [];
        $canEditSelf = $currentUser && in_array('accountingStaff', $userRoles, true);
        $canEditKTT = $currentUser && in_array('accountingManager', $userRoles, true);
        $canEditHR = false; // Placeholder, chưa mở quyền
        $canEditDirector = $currentUser && in_array('superAdmin', $userRoles, true);
        $canEditFinal = $currentUser && in_array('superAdmin', $userRoles, true);

        // Lưu dữ liệu
        if (!empty($selfScores)) {
            $appraisal->self_scores = json_encode($selfScores, JSON_UNESCAPED_UNICODE);
        }
        if (!empty($kttScores)) {
            $appraisal->ktt_scores = json_encode($kttScores, JSON_UNESCAPED_UNICODE);
        }
        if (!empty($totalsSelf)) {
            $appraisal->totals_self = json_encode($totalsSelf, JSON_UNESCAPED_UNICODE);
        }
        if (!empty($totalsKtt)) {
            $appraisal->totals_ktt = json_encode($totalsKtt, JSON_UNESCAPED_UNICODE);
        }

        if ($canEditHR && request()->filled('hr_review')) {
            $appraisal->hr_review = request('hr_review');
        }
        if ($canEditDirector && request()->filled('director_review')) {
            $appraisal->director_review = request('director_review');
        }
        if ($canEditFinal && request()->filled('final_result')) {
            $appraisal->final_result = request('final_result');
        }

        $appraisal->save();

        return redirect()->route($this->route['appraisal'], ['id' => $instance->id])
            ->with('success', __('Lưu đánh giá thành công.'));
    }
}
