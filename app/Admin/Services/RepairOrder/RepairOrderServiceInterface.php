<?php

namespace App\Admin\Services\RepairOrder;

use Illuminate\Http\Request;

interface RepairOrderServiceInterface
{
    public function store(Request $request);

    public function update(Request $request);

    public function delete($id);
}
