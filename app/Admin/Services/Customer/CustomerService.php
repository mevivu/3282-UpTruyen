<?php

namespace App\Admin\Services\Customer;

use App\Admin\Services\Customer\CustomerServiceInterface;
use  App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Repositories\Admin\AdminRepositoryInterface;
use Illuminate\Http\Request;
use App\Enums\Role\Role;
use App\Models\AssignmentHistory;
use App\Services\NotificationService;
use DB;

class CustomerService implements CustomerServiceInterface
{
    protected $notificationService;
    protected $adminRepository;
    protected $data;

    protected $repository;

    public function __construct(CustomerRepositoryInterface $repository, NotificationService $notificationService, AdminRepositoryInterface $adminRepository)
    {
        $this->repository = $repository;
        $this->notificationService = $notificationService;
        $this->adminRepository = $adminRepository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();

        $this->data['password'] = bcrypt($this->data['password']);

        $customer = $this->repository->create($this->data);
        $this->repository->assignRoles($customer, [Role::Customer]);

        if ($customer->admin_id) {
            AssignmentHistory::create([
                'customer_id' => $customer->id,
                'admin_id' => $customer->admin_id,
            ]);

            $this->notificationService->sendNotificationAdmin(
                'Khách hàng mới',
                'Bạn vừa được phân khách hàng mới. Mã khách hàng: ' . $customer->id,
                collect([$customer->admin]),
                route('admin.customer.edit', $customer->id)
            );
        }

        $this->notificationService->sendNotificationAdmin(
            'Khách hàng mới',
            'Có khách hàng mới vừa được tạo hãy tiến hành phân bổ. Mã khách hàng: ' . $customer->id,
            getAdminByRole(['businessManager']),
            route('admin.customer.edit', $customer->id)
        );

        return $customer;
    }


    public function update(Request $request)
    {
        $this->data = $request->validated();

        if ($this->data['password'] == '') {
            unset($this->data['password']);
        } else {
            $this->data['password'] = bcrypt($this->data['password']);
        }

        $customer = $this->repository->findOrFail($this->data['id']);
        $oldAdminId = $customer->admin_id;

        if (!isset($this->data['admin_id']) && !isEmployee()) {
            $this->data['admin_id'] = null;
        }

        // Kiểm tra nếu admin_id đã thay đổi
        if (isset($this->data['admin_id']) && $oldAdminId !== $this->data['admin_id']) {
            if ($this->data['admin_id']) {
                // Tạo assignment history cho admin mới
                AssignmentHistory::create([
                    'customer_id' => $customer->id,
                    'admin_id' => $this->data['admin_id'],
                ]);

                $newAdmin = $this->adminRepository->findOrFail($this->data['admin_id']);
                if ($newAdmin) {
                    $this->notificationService->sendNotificationAdmin(
                        'Khách hàng mới',
                        'Bạn vừa được phân khách hàng mới. Mã khách hàng: ' . $customer->id,
                        collect([$newAdmin]),
                        route('admin.customer.edit', $customer->id)
                    );
                }
            }
        }

        // Xử lý new_approach_note
        if ($request->filled('new_approach_note')) {
            $customer = $this->repository->findOrFail($this->data['id']);
            $existingApproaches = [];

            if (!empty($customer->approaches)) {
                $existingApproaches = json_decode($customer->approaches, true) ?? [];
            }

            // Thêm approach mới vào danh sách
            $existingApproaches[] = [
                'note' => $request->input('new_approach_note'),
                'time' => now()->format('Y-m-d H:i:s')
            ];

            $this->data['approaches'] = json_encode($existingApproaches);
        }

        return $this->repository->update($this->data['id'], $this->data);
    }

    public function delete($id)
    {
        if (auth('admin')->user()->hasRole('superAdmin')) {
            return $this->repository->delete($id);
        }
    }
}
