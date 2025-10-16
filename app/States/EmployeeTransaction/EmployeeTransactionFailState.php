<?php

namespace App\States\EmployeeTransaction;

use App\Enums\Payment\PaymentStatus;
use App\Models\EmployeeTransaction;
use App\Traits\HandleException;

class EmployeeTransactionFailState implements EmployeeTransactionState
{
    use HandleException;
    protected $employeeTransaction;

    public function __construct(EmployeeTransaction $employeeTransaction)
    {
        $this->employeeTransaction = $employeeTransaction;
    }

    public function fail()
    {
        return $this;
    }

    public function success()
    {
        $this->handleTransactionStatusException();
    }

    public function processing()
    {
        $this->handleTransactionStatusException();
    }
}
