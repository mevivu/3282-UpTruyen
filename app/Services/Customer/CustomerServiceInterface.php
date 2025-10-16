<?php

namespace App\Services\Customer;

use Illuminate\Http\Request;

interface CustomerServiceInterface
{
    public function updatePassword(Request $request);

}