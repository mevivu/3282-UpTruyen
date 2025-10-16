<?php

namespace App\States\OrderFood;

use App\Enums\Order\OrderFoodStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class PreparingByRestaurantState implements OrderFoodState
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
        // Already in this state
        return $this;
    }

    public function ready_for_delivery()
    {
        $this->order->order_food_status = OrderFoodStatus::ReadyForDelivery;
        $this->order->save();

        $this->notificationService->notifyFoodReadyForDelivery($this->order);
        return new ReadyForDeliveryState($this->order, $this->notificationService);
    }

    public function delivered_by_restaurant()
    {
        $this->handleOrderStatusException();
    }

    public function cancel_by_restaurant()
    {
        $this->order->order_food_status = OrderFoodStatus::CancelledByRestaurant;
        $this->order->save();

        $this->notificationService->notifyFoodCancelled($this->order);
        return new CancelledByRestaurantState($this->order, $this->notificationService);
    }
}
