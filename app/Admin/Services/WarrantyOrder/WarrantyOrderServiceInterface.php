<?php

namespace App\Admin\Services\WarrantyOrder;

use Illuminate\Http\Request;

interface WarrantyOrderServiceInterface
{
    public function store(Request $request);

    public function update(Request $request);

    public function delete($id);
}
