<?php

namespace App\Api\V1\Services\ShoppingCart;

use Illuminate\Http\Request;

interface ShoppingCartServiceInterface
{
    public function store(Request $request);
    public function update(Request $request);
    public function deleteMultiple(Request $request);
}
