<?php

namespace App\States\Order;

use App\Admin\Repositories\EmployeeTransaction\EmployeeTransactionRepositoryInterface;
use App\Enums\Business\BusinessService;
use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class ProcessingState implements OrderState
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

    public function delivery_arrived()
    {
        $this->order->order_status = OrderStatus::DeliveryArrived;
        $this->order->save();

        $this->notificationService->notifyOrderDeliveryArrived($this->order);
        return new DeliveryArrivedState($this->order, $this->notificationService);
    }

    public function cancelled()
    {
        $this->handleOrderStatusException();
    }

    // All other methods throw exceptions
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
        $this->handleOrderStatusException();
    }

    public function arrived()
    {
        $this->handleOrderStatusException();
    }

    public function processing()
    {
        // Already in this state
        return $this;
    }

    public function price_inquiry()
    {
        $this->handleOrderStatusException();
    }

    public function waiting_for_staff()
    {
        $this->handleOrderStatusException();
    }

    public function completed()
    {
        $this->order->order_status = OrderStatus::Completed;
        $this->order->save();

        $this->notificationService->notifyOrderCompleted($this->order);
        return new CompletedState($this->order, $this->notificationService);
        $this->handleOrderStatusException();
    }
}
