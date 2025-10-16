<?php

namespace App\Admin\Services\Order;

use Illuminate\Http\Request;

interface OrderServiceInterface
{
    public function store(Request $request);

    public function update(Request $request);

    public function delete($id);
}
