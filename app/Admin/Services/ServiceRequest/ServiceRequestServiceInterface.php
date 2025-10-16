<?php

namespace App\Admin\Services\ServiceRequest;

use App\Admin\Http\Requests\ServiceRequest\ServiceRequestRequest;

interface ServiceRequestServiceInterface
{
    public function store(ServiceRequestRequest $request);
    public function update(ServiceRequestRequest $request);
    public function delete($id);
}
