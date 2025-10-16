<?php

namespace App\States\Order;

use App\Admin\Repositories\EmployeeTransaction\EmployeeTransactionRepositoryInterface;
use App\Enums\Business\BusinessService;
use App\Enums\Order\OrderStatus;
use App\Models\Order;
use App\Services\NotificationService;
use App\Traits\HandleException;

class ArrivedState implements OrderState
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

    public function processing()
    {
        $this->order->order_status = OrderStatus::Processing;
        $this->order->save();

        $isFixedPrice = BusinessService::getOptionFlags($this->order->order_service)['is_fixed_price'];
        // XỬ LÝ NẾU ĐƠN CHƯA CÓ GIÁ SẴN THÌ TRỪ TIỀN NHÂN VIÊN
        if (!$isFixedPrice) {
            $requiredAmount = $this->order->order_commission_amount;
            $currentBalance = $this->order->employee->employee_wallet_balance;

            if ($currentBalance <= $requiredAmount) {
                $this->handleNotEnoughMoneyException($currentBalance, $requiredAmount);
            }

            app(EmployeeTransactionRepositoryInterface::class)
                ->createTransactionWhenConfirmOrder($this->order);

            $this->order->employee->update([
                'employee_wallet_balance' => $currentBalance - $requiredAmount,
            ]);
        }

        $this->notificationService->notifyOrderProcessing($this->order);
        return new ProcessingState($this->order, $this->notificationService);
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
        // Already in this state
        return $this;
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
