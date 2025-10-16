<?php

namespace App\Admin\Services\OrderTask;

use Illuminate\Http\Request;

interface OrderTaskServiceInterface
{
    public function store(Request $request);
    public function update(Request $request);
}
