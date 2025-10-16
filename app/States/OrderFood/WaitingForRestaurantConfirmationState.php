<?php

namespace App\States\OrderFood;

use App\Enums\Order\OrderFoodStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class WaitingForRestaurantConfirmationState implements OrderFoodState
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
        return $this;
    }

    public function confirm_by_restaurant()
    {
        $this->order->order_food_status = OrderFoodStatus::ConfirmedByRestaurant;
        $this->order->save();

        $this->notificationService->notifyFoodConfirmed($this->order);
        return new ConfirmedByRestaurantState($this->order, $this->notificationService);
    }

    public function preparing_by_restaurant()
    {
        $this->handleOrderStatusException();
    }

    public function ready_for_delivery()
    {
        $this->handleOrderStatusException();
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
