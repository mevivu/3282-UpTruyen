<?php

namespace App\States\Order;

use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class NoStatusState implements OrderState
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

    public function order_confirmed()
    {
        $this->handleOrderStatusException();
    }

    public function price_inquiry()
    {
        $this->order->update([
            'order_status' => OrderStatus::PriceInquiry,
        ]);
        $this->notificationService->notifyOrderPriceInquiry($this->order);
        return new PriceInquiryState($this->order, $this->notificationService);
    }

    public function cancelled()
    {
        $this->order->update([
            'order_status' => OrderStatus::Cancelled,
            'order_cancel_reason' => request()->input('order_cancel_reason') ?? null,
        ]);

        return new CancelledState($this->order, $this->notificationService);
    }

    // All other methods throw exceptions
    public function pending()
    {
        $this->order->order_status = OrderStatus::Pending;
        $this->order->save();
        $this->notificationService->notifyOrderPending($this->order);
        return new PendingState($this->order, $this->notificationService);
    }

    public function on_the_way()
    {
        $this->handleOrderStatusException();
    }

    public function processing()
    {
        $this->handleOrderStatusException();
    }

    public function arrived()
    {
        $this->handleOrderStatusException();
    }

    public function no_status()
    {
        // Already in this state
        return $this;
    }

    public function completed()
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
