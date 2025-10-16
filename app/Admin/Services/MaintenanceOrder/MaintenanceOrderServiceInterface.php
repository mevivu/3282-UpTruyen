<?php

namespace App\Admin\Services\MaintenanceOrder;

use Illuminate\Http\Request;

interface MaintenanceOrderServiceInterface
{
    public function store(Request $request);

    public function update(Request $request);

    public function delete($id);
}
