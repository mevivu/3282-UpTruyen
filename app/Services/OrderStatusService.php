<?php

namespace App\Services;

use App\Enums\Order\OrderFoodStatus;
use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\States\Order\ArrivedState;
use App\States\Order\CancelledState;
use App\States\Order\CompletedState;
use App\States\Order\DeliveryArrivedState;
use App\States\Order\NoStatusState;
use App\States\Order\OnTheWayState;
use App\States\Order\OrderConfirmedState;
use App\States\Order\OrderState;
use App\States\Order\PendingState;
use App\States\Order\PriceInquiryState;
use App\States\Order\ProcessingState;
use App\States\Order\WaitingForStaffState;
use App\States\OrderFood\CancelledByRestaurantState;
use App\States\OrderFood\ConfirmedByRestaurantState;
use App\States\OrderFood\DeliveredByRestaurantState;
use App\States\OrderFood\OrderFoodState;
use App\States\OrderFood\PreparingByRestaurantState;
use App\States\OrderFood\ReadyForDeliveryState;
use App\States\OrderFood\WaitingForRestaurantConfirmationState;

class OrderStatusService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function changeStatus(Order $order, $newStatus, $oldStatus = null)
    {
        if ($oldStatus && $oldStatus === $newStatus) {
            return;
        }

        $state = $this->getStateFromStatus($order, $oldStatus ?? $order->order_status);

        switch ($newStatus) {
            case OrderStatus::Pending()->value:
                $state = $state->pending();
                break;
            case OrderStatus::OrderConfirmed()->value:
                $state = $state->order_confirmed();
                break;
            case OrderStatus::OnTheWay()->value:
                $state = $state->on_the_way();
                break;
            case OrderStatus::Arrived()->value:
                $state = $state->arrived();
                break;
            case OrderStatus::Processing()->value:
                $state = $state->processing();
                break;
            case OrderStatus::Completed()->value:
                $state = $state->completed();
                break;
            case OrderStatus::Cancelled()->value:
                $state = $state->cancelled();
                break;
            case OrderStatus::PriceInquiry()->value:
                $state = $state->price_inquiry();
                break;
            case OrderStatus::WaitingForStaff()->value:
                $state = $state->waiting_for_staff();
                break;
            case OrderStatus::DeliveryArrived()->value:
                $state = $state->delivery_arrived();
                break;
            default:
                break;
        }

        return $state;
    }

    protected function getStateFromStatus(Order $order, string $status): OrderState
    {
        switch ($status) {
            case OrderStatus::NoStatus()->value:
                return new NoStatusState($order, $this->notificationService);
            case OrderStatus::Pending()->value:
                return new PendingState($order, $this->notificationService);
            case OrderStatus::OrderConfirmed()->value:
                return new OrderConfirmedState($order, $this->notificationService);
            case OrderStatus::OnTheWay()->value:
                return new OnTheWayState($order, $this->notificationService);
            case OrderStatus::Arrived()->value:
                return new ArrivedState($order, $this->notificationService);
            case OrderStatus::Processing()->value:
                return new ProcessingState($order, $this->notificationService);
            case OrderStatus::Completed()->value:
                return new CompletedState($order, $this->notificationService);
            case OrderStatus::Cancelled()->value:
                return new CancelledState($order, $this->notificationService);
            case OrderStatus::PriceInquiry()->value:
                return new PriceInquiryState($order, $this->notificationService);
            case OrderStatus::WaitingForStaff()->value:
                return new WaitingForStaffState($order, $this->notificationService);
            case OrderStatus::DeliveryArrived()->value:
                return new DeliveryArrivedState($order, $this->notificationService);
            default:
                throw new \InvalidArgumentException("Invalid order status: " . $status);
        }
    }


    public function changeFoodStatus(Order $order, $newStatus, $oldStatus = null)
    {
        if ($oldStatus && $oldStatus === $newStatus) {
            return; // No change needed
        }

        $state = $this->getFoodStateFromStatus($order, $oldStatus ?? $order->order_food_status);

        switch ($newStatus) {
            case OrderFoodStatus::WaitingForRestaurantConfirmation()->value:
                $state = $state->waiting_for_restaurant_confirmation();
                break;
            case OrderFoodStatus::ConfirmedByRestaurant()->value:
                $state = $state->confirm_by_restaurant();
                break;
            case OrderFoodStatus::PreparingByRestaurant()->value:
                $state = $state->preparing_by_restaurant();
                break;
            case OrderFoodStatus::ReadyForDelivery()->value:
                $state = $state->ready_for_delivery();
                break;
            case OrderFoodStatus::DeliveredByRestaurant()->value:
                $state = $state->delivered_by_restaurant();
                break;
            case OrderFoodStatus::CancelledByRestaurant()->value:
                $state = $state->cancel_by_restaurant();
                break;
            default:
                throw new \InvalidArgumentException("Invalid food status transition");
        }

        return $state;
    }

    protected function getFoodStateFromStatus(Order $order, string $status): OrderFoodState
    {
        switch ($status) {
            case OrderFoodStatus::WaitingForRestaurantConfirmation()->value:
                return new WaitingForRestaurantConfirmationState($order, $this->notificationService);
            case OrderFoodStatus::ConfirmedByRestaurant()->value:
                return new ConfirmedByRestaurantState($order, $this->notificationService);
            case OrderFoodStatus::PreparingByRestaurant()->value:
                return new PreparingByRestaurantState($order, $this->notificationService);
            case OrderFoodStatus::ReadyForDelivery()->value:
                return new ReadyForDeliveryState($order, $this->notificationService);
            case OrderFoodStatus::DeliveredByRestaurant()->value:
                return new DeliveredByRestaurantState($order, $this->notificationService);
            case OrderFoodStatus::CancelledByRestaurant()->value:
                return new CancelledByRestaurantState($order, $this->notificationService);
            default:
                throw new \InvalidArgumentException("Invalid order food status: " . $status);
        }
    }
}
