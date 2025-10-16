<?php

namespace App\Admin\Http\Controllers\VehicleType;

use App\Admin\Http\Controllers\BaseSearchSelectController;
use App\Admin\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Admin\Http\Resources\VehicleType\VehicleTypeSearchSelectResource;

class VehicleTypeSearchSelectController extends BaseSearchSelectController
{
    public function __construct(
        VehicleTypeRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }

    protected function data()
    {
        $this->instance = $this->repository->searchAllLimit(
            $this->request->input('term', '')
        );
    }

    protected function selectResponse()
    {
        $this->instance = [
            'results' => VehicleTypeSearchSelectResource::collection($this->instance),
            'pagination' => [
                'more' => $this->instance->hasMorePages()
            ]
        ];
    }
}
