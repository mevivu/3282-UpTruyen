<?php

namespace App\Admin\Http\Controllers\Customer;

use App\Admin\Http\Controllers\BaseSearchSelectController;
use App\Admin\Http\Resources\Customer\CustomerOrderSearchSelectResource;
use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Http\Resources\Customer\CustomerSearchSelectResource;

class CustomerOrderSearchSelectController extends BaseSearchSelectController
{
    public function __construct(
        CustomerRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }

    protected function data()
    {
        $this->instance = $this->repository->searchAllLimit(
            $this->request->input('term', ''),
            $this->request->input('business_id', 0),
        );
    }

    protected function selectResponse()
    {
        $this->instance = [
            'results' => CustomerOrderSearchSelectResource::collection($this->instance),
            'pagination' => [
                'more' => $this->instance->hasMorePages()
            ]
        ];
    }
}
