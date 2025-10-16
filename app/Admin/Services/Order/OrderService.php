<?php

namespace App\Admin\Services\Order;

use App\Admin\Repositories\Order\OrderRepositoryInterface;
use App\Admin\Repositories\Admin\AdminRepositoryInterface;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Admin\Traits\Setup;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class OrderService implements OrderServiceInterface
{
    use Setup;
    protected $data;
    protected $orderRepository;
    protected $notificationService;
    protected $adminRepository;
    protected $vehicleRepository;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        NotificationService $notificationService,
        AdminRepositoryInterface $adminRepository,
        VehicleRepositoryInterface $vehicleRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->notificationService = $notificationService;
        $this->adminRepository = $adminRepository;
        $this->vehicleRepository = $vehicleRepository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $this->data['total_amount'] = 0;
        $this->data['code'] = $this->generateOrderCode();
        if (isEmployee()) {
            $this->data['admin_id'] = auth('admin')->id();
        }

        $vehicle = $this->vehicleRepository->findOrFail($this->data['vehicle_id']);
        $this->data['total_amount'] += $vehicle->price;

        if (isset($this->data['vehicle_box_id']) && is_array($this->data['vehicle_box_id'])) {
            $vehicleBoxIds = $this->data['vehicle_box_id'];
            $vehicleBoxes = $vehicle->vehicle_boxes()->whereIn('id', $vehicleBoxIds)->get();
            foreach ($vehicleBoxes as $box) {
                $this->data['total_amount'] += $box->price;
            }

            $this->data['vehicle_box_id'] = json_encode($vehicleBoxIds);
        }

        $order = $this->orderRepository->create($this->data);
        return $order;
    }

    public function update(Request $request)
    {
        $this->data = $request->validated();
        $order = $this->orderRepository->findOrFail($this->data['id']);

        $oldStatus = $order->status;
        $order->update($this->data);

        // Kiểm tra nếu trạng thái đã thay đổi
        if (isset($this->data['status']) && $oldStatus !== $this->data['status']) {
            $statusMessages = [
                'pending' => 'đã được đánh dấu Chờ duyệt',
                'approved' => 'đã được đánh dấu Đã duyệt',
                'rejected' => 'đã được đánh dấu Bị từ chối',
                'completed' => 'đã được đánh dấu Hoàn tất',
            ];

            if ($this->data['status'] == 'completed') {
                $this->notificationService->sendNotificationAdmin(
                    'Đơn hàng đã hoàn thành',
                    'Đơn hàng ' . $order->id . ' đã được đánh dấu Hoàn tất',
                    getAdminByRole(['businessManager']),
                    route('admin.order.edit', $order->id)
                );
            }

            $statusMessage = $statusMessages[$this->data['status']] ?? 'đã được cập nhật trạng thái';

            // Gửi thông báo cho admin_id của đơn hàng
            if ($order->admin_id) {
                $admin = $order->admin;
                if ($admin) {
                    $this->notificationService->sendNotificationAdmin(
                        'Cập nhật trạng thái đơn hàng',
                        'Đơn hàng ' . $order->id . ' ' . $statusMessage,
                        collect([$admin]),
                        route('admin.order.edit', $order->id)
                    );
                }
            }
        }

        return $order;
    }

    public function delete($id)
    {
        return $this->orderRepository->delete($id);
    }

    public function sendRequest($id)
    {
        $order = $this->orderRepository->findOrFail($id);
        $this->notificationService->sendNotificationAdmin(
            'Yêu cầu duyệt đơn hàng',
            'Bạn có yêu cầu duyệt đơn hàng. Mã đơn hàng: ' .
                $order->id,
            getAdminByRole(['superAdmin', 'businessManager', 'businessAdmin']),
            route('admin.order.edit', $order->id)
        );
        return $order;
    }
}
