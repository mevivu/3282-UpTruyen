<?php

namespace App\States\Order;

use App\Admin\Repositories\EmployeeTransaction\EmployeeTransactionRepositoryInterface;
use App\Enums\Business\BusinessService;
use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class PendingState implements OrderState
{
    use HandleException;
    protected $order;
    protected $notificationService;

    public function __construct(Order $order, NotificationService $notificationService)
    {
        $this->order = $order;
        $this->notificationService = $notificationService;
    }

    public function no_status()
    {
        $this->handleOrderStatusException();
    }

    public function pending()
    {
        // Already in pending state
        return $this;
    }

    public function order_confirmed()
    {
        $this->order->order_status = OrderStatus::OrderConfirmed;

        if ($this->order->order_restaurant) {
            $restaurantAdmins = $order->restaurant->admins ?? [];
            foreach ($restaurantAdmins as $restaurantAdmin) {
                $restaurantAdmin->admin_restaurant_businesses()->syncWithoutDetaching([$this->order->order_business]);
            }
            $this->order->restaurant->businesses()->syncWithoutDetaching([$this->order->order_business]);
        }
        $isFixedPrice = BusinessService::getOptionFlags($this->order->order_service)['is_fixed_price'];

        // XỬ LÝ NẾU ĐƠN CÓ GIÁ SẴN THÌ TRỪ TIỀN NHÂN VIÊN
        if ($isFixedPrice) {
            if ($this->order->employee) {
                $requiredAmount = $this->order->order_commission_amount;
                $currentBalance = $this->order->employee->employee_wallet_balance;

                if ($currentBalance < $requiredAmount) {
                    $this->handleNotEnoughMoneyException($currentBalance, $requiredAmount);
                }

                app(EmployeeTransactionRepositoryInterface::class)
                    ->createTransactionWhenConfirmOrder($this->order);

                $this->order->employee->update([
                    'employee_wallet_balance' => $currentBalance - $requiredAmount,
                ]);
            } else {
                $this->handleNoEmployeeException();
            }
        }

        $this->order->save();

        $this->notificationService->notifyOrderConfirmed($this->order);
        return new OrderConfirmedState($this->order, $this->notificationService);
    }

    public function cancelled()
    {
        $this->order->update([
            'order_status' => OrderStatus::Cancelled,
            'order_cancel_reason' => request()->input('order_cancel_reason') ?? null,
        ]);
        $this->notificationService->notifyOrderCancelled($this->order);
        return new CancelledState($this->order, $this->notificationService);
    }

    // Implement other methods with appropriate exceptions
    public function on_the_way()
    {
        $this->handleOrderStatusException();
    }

    public function arrived()
    {
        $this->handleOrderStatusException();
    }

    public function processing()
    {
        $this->handleOrderStatusException();
    }

    public function completed()
    {
        $this->handleOrderStatusException();
    }

    public function price_inquiry()
    {
        $this->handleOrderStatusException();
    }

    public function waiting_for_staff()
    {
        $this->handleOrderStatusException();
    }

    public function delivery_arrived()
    {
        $this->handleOrderStatusException();
    }
}
