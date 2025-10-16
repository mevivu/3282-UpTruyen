<?php

namespace App\Admin\Services\Service;

use App\Admin\Http\Requests\Service\ServiceRequest;

interface ServiceServiceInterface
{
    public function store(ServiceRequest $request);
    public function update(ServiceRequest $request);
    public function delete($id);
}
