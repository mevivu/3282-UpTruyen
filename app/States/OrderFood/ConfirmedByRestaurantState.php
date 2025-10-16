<?php

namespace App\States\OrderFood;

use App\Enums\Order\OrderFoodStatus;
use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class ConfirmedByRestaurantState implements OrderFoodState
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
        // Already in this state
        return $this;
    }

    public function preparing_by_restaurant()
    {
        if ($this->order->order_status == OrderStatus::OrderConfirmed) {
            $this->order->order_food_status = OrderFoodStatus::PreparingByRestaurant;
            $this->order->save();

            $this->notificationService->notifyFoodPreparing($this->order);
            return new PreparingByRestaurantState($this->order, $this->notificationService);
        } else {
            $this->handleOrderStatusException();
        }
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
