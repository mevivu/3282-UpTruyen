<?php

namespace App\Admin\Http\Controllers\CustomerCategory;

use App\Admin\Http\Controllers\BaseSearchSelectController;
use App\Admin\Repositories\CustomerCategory\CustomerCategoryRepositoryInterface;
use App\Admin\Http\Resources\CustomerCategory\CustomerCategorySearchSelectResource;

class CustomerCategorySearchSelectController extends BaseSearchSelectController
{
    public function __construct(
        CustomerCategoryRepositoryInterface $repository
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
            'results' => CustomerCategorySearchSelectResource::collection($this->instance),
            'pagination' => [
                'more' => $this->instance->hasMorePages()
            ]
        ];
    }
}
