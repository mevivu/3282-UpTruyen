<?php

namespace App\States\EmployeeTransaction;

use App\Enums\Employee\EmployeePaymentPurpose;
use App\Enums\Payment\PaymentStatus;
use App\Models\EmployeeTransaction;
use App\Traits\HandleException;

class EmployeeTransactionProcessingState implements EmployeeTransactionState
{
    use HandleException;
    protected $employeeTransaction;

    public function __construct(EmployeeTransaction $employeeTransaction)
    {
        $this->employeeTransaction = $employeeTransaction;
    }

    public function fail()
    {
        $this->employeeTransaction->status = PaymentStatus::Fail;
        if ($this->employeeTransaction->payment_purpose == EmployeePaymentPurpose::EmployeeWalletWithdrawal) {
            $this->employeeTransaction->to_employee()->increment('employee_wallet_balance', $this->employeeTransaction->amount);
        }
        $this->employeeTransaction->save();
    }

    public function success()
    {
        $this->employeeTransaction->status = PaymentStatus::Success;
        if ($this->employeeTransaction->payment_purpose == EmployeePaymentPurpose::EmployeeWalletDeposit || $this->employeeTransaction->payment_purpose == EmployeePaymentPurpose::Other) {
            $this->employeeTransaction->to_employee()->increment('employee_wallet_balance', $this->employeeTransaction->amount);
        }
        $this->employeeTransaction->save();
    }

    public function processing()
    {
        return $this;
    }
}
