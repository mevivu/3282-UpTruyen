<?php

namespace App\States\EmployeeTransaction;

use App\Models\EmployeeTransaction;
use App\Traits\HandleException;

class EmployeeTransactionSuccessState implements EmployeeTransactionState
{
    use HandleException;
    protected $employeeTransaction;

    public function __construct(EmployeeTransaction $employeeTransaction)
    {
        $this->employeeTransaction = $employeeTransaction;
    }

    public function fail()
    {
        $this->handleTransactionStatusException();
    }

    public function success()
    {
        return $this;
    }

    public function processing()
    {
        $this->handleTransactionStatusException();
    }
}
