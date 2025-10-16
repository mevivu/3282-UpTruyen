<?php

namespace App\Services;

use App\Enums\Payment\PaymentStatus;
use App\Models\EmployeeTransaction;
use App\States\EmployeeTransaction\EmployeeTransactionFailState;
use App\States\EmployeeTransaction\EmployeeTransactionProcessingState;
use App\States\EmployeeTransaction\EmployeeTransactionState;
use App\States\EmployeeTransaction\EmployeeTransactionSuccessState;

class EmployeeTransactionStatusService
{
    public function changeStatus(EmployeeTransaction $employeeTransaction, $newStatus, $oldStatus = null)
    {
        if ($oldStatus && $oldStatus === $newStatus) {
            return;
        }

        $state = $this->getStateFromStatus($employeeTransaction, $oldStatus ?? $employeeTransaction->status);

        switch ($newStatus) {
            case PaymentStatus::Processing()->value:
                $state = $state->processing();
                break;
            case PaymentStatus::Fail()->value:
                $state = $state->fail();
                break;
            case PaymentStatus::Success()->value:
                $state = $state->success();
                break;
            default:
                break;
        }

        return $state;
    }

    protected function getStateFromStatus(EmployeeTransaction $employeeTransaction, string $status): EmployeeTransactionState
    {
        switch ($status) {
            case PaymentStatus::Processing()->value:
                return new EmployeeTransactionProcessingState($employeeTransaction);
            case PaymentStatus::Fail()->value:
                return new EmployeeTransactionFailState($employeeTransaction);
            case PaymentStatus::Success()->value:
                return new EmployeeTransactionSuccessState($employeeTransaction);
            default:
                throw new \InvalidArgumentException("Invalid order status: " . $status);
        }
    }
}
