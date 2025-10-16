<?php

namespace App\Services\Employee;

use Illuminate\Http\Request;

interface EmployeeServiceInterface
{
    public function updatePassword(Request $request);

}