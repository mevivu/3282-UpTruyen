<?php

namespace App\Api\V1\Services\ServiceRequest;

use Illuminate\Http\Request;

interface ServiceRequestServiceInterface
{
    public function storeWarranty(Request $request);
    public function storeRepair(Request $request);
    public function storeMaintenance(Request $request);
    public function cancel($id);
}
