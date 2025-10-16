<?php

namespace App\States\Order;

use App\Models\Order;
use App\Traits\HandleException;

class CompletedState implements OrderState
{
    use HandleException;
    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function no_status()
    {
        $this->handleOrderStatusException();
    }

    // All methods throw exceptions as this is a final state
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
        $this->handleOrderStatusException();
    }

    public function completed()
    {
        // Already in completed state
        return $this;
    }

    public function cancelled()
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
