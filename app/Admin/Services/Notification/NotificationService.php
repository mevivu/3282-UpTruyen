<?php

namespace App\Admin\Services\Notification;

use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Repositories\Employee\EmployeeRepositoryInterface;
use App\Admin\Repositories\Notification\NotificationRepositoryInterface;
use App\Admin\Traits\AuthService;
use App\Enums\Notification\NotificationType;
use App\Models\Employee;
use App\Traits\NotifiesViaFirebase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationService implements NotificationServiceInterface
{
    use AuthService, NotifiesViaFirebase;

    protected $data;

    protected $repository;
    private CustomerRepositoryInterface $customerRepository;
    private EmployeeRepositoryInterface $employeeRepository;

    public function __construct(
        NotificationRepositoryInterface $repository,
        CustomerRepositoryInterface        $customerRepository,
        EmployeeRepositoryInterface        $employeeRepository,
    ) {
        $this->repository = $repository;
        $this->customerRepository = $customerRepository;
        $this->employeeRepository = $employeeRepository;
    }

    public function updateDeviceToken($request)
    {
        try {
            $data = $request->validate([
                'device_token' => 'required|string'
            ]);
            if (auth('admin')->check()) {
                $this->employeeRepository->update(auth('admin')->id(), [
                    'device_token' => $data['device_token'],
                ]);
                return response()->json(['status' => 200, 'message' => __('success')], 200);
            } else if (auth('customer')->check()) {
                $this->customerRepository->update(auth('customer')->id(), [
                    'customer_deviceToken' => $data['device_token'],
                ]);
                return response()->json(['status' => 200, 'message' => __('success')], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => __('fail'), 'error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();

        try {
            DB::beginTransaction();

            $role = $this->data['role'];

            if ($role === 'customer') {
                $this->handleCustomerNotifications();
            } else {
                $this->handleEmployeeNotifications();
            }

            DB::commit();
            return true;
        } catch (\Throwable $th) {
            throw $th;
            DB::rollBack();
            return false;
        }
    }

    private function handleEmployeeNotifications()
    {

        $query = $this->employeeRepository->getQueryBuilder()
            ->whereHas('roles', function ($q) {
                $q->where('name', $this->data['role']);
            });

        if (isset($this->data['employee_id']) && !empty($this->data['employee_id'])) {
            $query->whereIn('id', $this->data['employee_id']);
        }

        $employees = $query->get();

        // Tạo notification records cho từng employee
        $notifications = [];
        foreach ($employees as $employee) {
            $notificationData = $this->data;
            $notificationData['admin_id'] = $employee->id;
            $notifications[] = $this->repository->create($notificationData);
        }

        // Gửi Firebase một lần cho tất cả employees
        if ($this->data['is_push_notification'] && !empty($notifications)) {
            $deviceTokens = $employees->pluck('device_token')->filter()->toArray();
            if (!empty($deviceTokens)) {
                $firstNotification = $notifications[0];
                $this->sendFirebaseNotification($deviceTokens, null, $firstNotification->title, $firstNotification->message, route('admin.notification.show', $firstNotification->id));
            }
        }

        // Gửi email một lần cho tất cả employees
        if ($this->data['is_email_notification']) {
            $emails = $employees->pluck('email')->filter()->toArray();
            if (!empty($emails)) {
                $firstNotification = $notifications[0];
                sendMail($firstNotification->title, $firstNotification->message, $emails);
            }
        }
    }

    private function handleCustomerNotifications()
    {
        $query = $this->customerRepository->getQueryBuilder()
            ->whereHas('roles', function ($q) {
                $q->where('name', $this->data['role']);
            });

        if (isset($this->data['customer_id']) && !empty($this->data['customer_id'])) {
            $query->whereIn('id', $this->data['customer_id']);
        }

        $customers = $query->get();

        // Tạo notification records cho từng customer
        $notifications = [];
        foreach ($customers as $customer) {
            $notificationData = $this->data;
            $notificationData['customer_id'] = $customer->id;
            $notifications[] = $this->repository->create($notificationData);
        }

        // Gửi Firebase một lần cho tất cả customers
        if ($this->data['is_push_notification'] && !empty($notifications)) {
            $deviceTokens = $customers->pluck('customer_deviceToken')->filter()->toArray();
            if (!empty($deviceTokens)) {
                $firstNotification = $notifications[0];
                $this->sendFirebaseNotification($deviceTokens, null, $firstNotification->title, $firstNotification->message);
            }
        }

        // Gửi email một lần cho tất cả customers
        if ($this->data['is_email_notification']) {
            $emails = $customers->pluck('customer_email')->filter()->toArray();
            if (!empty($emails)) {
                $firstNotification = $notifications[0];
                sendMail($firstNotification->title, $firstNotification->message, $emails);
            }
        }
    }

    public function update(Request $request): object|bool
    {
        $this->data = $request->validated();

        return $this->repository->update($this->data['id'], $this->data);
    }

    public function delete($id): object|bool
    {
        return $this->repository->delete($id);
    }
}
