<?php

namespace App\States\EmployeeTransaction;

interface EmployeeTransactionState
{
    public function processing();
    public function success();
    public function fail();
}
