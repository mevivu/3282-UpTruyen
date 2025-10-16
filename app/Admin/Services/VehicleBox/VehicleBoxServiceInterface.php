<?php

namespace App\Admin\Services\VehicleBox;

use Illuminate\Http\Request;

interface VehicleBoxServiceInterface
{
    public function store(Request $request);
    public function update(Request $request);
    public function delete($id);
}
