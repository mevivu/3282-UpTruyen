<?php

namespace App\Admin\Http\Controllers\Customer;

use App\Admin\Http\Controllers\BaseSearchSelectController;
use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Http\Resources\Customer\CustomerSearchSelectResource;

class CustomerSearchSelectController extends BaseSearchSelectController
{
    public function __construct(
        CustomerRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }

    protected function selectResponse()
    {
        $this->instance = [
            'results' => CustomerSearchSelectResource::collection($this->instance),
            'pagination' => [
                'more' => $this->instance->hasMorePages()
            ]
        ];
    }
}
