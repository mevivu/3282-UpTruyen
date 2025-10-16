<?php

namespace App\Admin\Http\Controllers\Brand;

use App\Admin\Http\Controllers\BaseSearchSelectController;
use App\Admin\Repositories\Brand\BrandRepositoryInterface;
use App\Admin\Http\Resources\Brand\BrandSearchSelectResource;

class BrandSearchSelectController extends BaseSearchSelectController
{
    public function __construct(
        BrandRepositoryInterface $repository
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
            'results' => BrandSearchSelectResource::collection($this->instance),
            'pagination' => [
                'more' => $this->instance->hasMorePages()
            ]
        ];
    }
}
