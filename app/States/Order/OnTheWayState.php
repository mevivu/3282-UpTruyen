<?php

namespace App\States\Order;

use App\Admin\Repositories\EmployeeTransaction\EmployeeTransactionRepositoryInterface;
use App\Enums\Business\BusinessService;
use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class OnTheWayState implements OrderState
{
    use HandleException;
    protected $order;
    protected $notificationService;

    public function __construct(
        Order $order,
        NotificationService $notificationService,
    ) {
        $this->order = $order;
        $this->notificationService = $notificationService;
    }

    public function no_status()
    {
        $this->handleOrderStatusException();
    }

    public function arrived()
    {
        $this->order->order_status = OrderStatus::Arrived;
        $this->order->save();

        $this->notificationService->notifyOrderArrived($this->order);
        return new ArrivedState($this->order, $this->notificationService);
    }

    public function cancelled()
    {
        $this->order->update([
            'order_status' => OrderStatus::Cancelled,
            'order_cancel_reason' => request()->input('order_cancel_reason') ?? null,
        ]);

        $isFixedPrice = BusinessService::getOptionFlags($this->order->order_service)['is_fixed_price'];
        if ($isFixedPrice) {
            $requiredAmount = $this->order->order_commission_amount;
            $currentBalance = $this->order->employee->employee_wallet_balance;

            app(EmployeeTransactionRepositoryInterface::class)
                ->createTransactionWhenCustomerCancelOrder($this->order);

            $this->order->employee->update([
                'employee_wallet_balance' => $currentBalance + $requiredAmount,
            ]);
        }

        $this->notificationService->notifyOrderCancelled($this->order);
        return new CancelledState($this->order, $this->notificationService);
    }

    public function pending()
    {
        $this->handleOrderStatusException();
    }

    public function order_confirmed()
    {
        $this->handleOrderStatusException();
    }

    public function on_the_way()
    {
        // Already in this state
        return $this;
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
