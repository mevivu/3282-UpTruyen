<?php

namespace App\States\Order;

use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class WaitingForStaffState implements OrderState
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

    public function order_confirmed()
    {
        $this->order->order_status = OrderStatus::DeliveryArrived;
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

        return new CancelledState($this->order, $this->notificationService);
    }

    public function delivery_arrived()
    {
        $this->handleOrderStatusException();
    }

    // All other methods throw exceptions
    public function pending()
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
        $this->handleOrderStatusException();
    }
}
