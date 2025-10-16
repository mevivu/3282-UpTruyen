<?php

namespace App\States\Order;

use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class CancelledState implements OrderState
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
        $this->handleOrderStatusException();
    }

    public function on_the_way()
    {
        $this->handleOrderStatusException();
    }

    public function cancelled()
    {
        return $this;
    }

    public function pending()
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
