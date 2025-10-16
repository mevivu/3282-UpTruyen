<?php

namespace App\States\OrderFood;

use App\Enums\Order\OrderFoodStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class ReadyForDeliveryState implements OrderFoodState
{
    use HandleException;
    protected $order;
    protected $notificationService;

    public function __construct(Order $order, NotificationService $notificationService)
    {
        $this->order = $order;
        $this->notificationService = $notificationService;
    }

    public function waiting_for_restaurant_confirmation()
    {
        $this->handleOrderStatusException();
    }

    public function confirm_by_restaurant()
    {
        $this->handleOrderStatusException();
    }

    public function preparing_by_restaurant()
    {
        $this->handleOrderStatusException();
    }

    public function ready_for_delivery()
    {
        // Already in this state
        return $this;
    }

    public function delivered_by_restaurant()
    {
        $this->order->order_food_status = OrderFoodStatus::DeliveredByRestaurant;
        $this->order->save();

        $this->notificationService->notifyFoodDelivered($this->order);
        return new DeliveredByRestaurantState($this->order, $this->notificationService);
    }

    public function cancel_by_restaurant()
    {
        $this->handleOrderStatusException();
    }
}
