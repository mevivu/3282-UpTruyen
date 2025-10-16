<?php

namespace App\Admin\Http\Controllers\Material;

use App\Admin\Http\Controllers\BaseSearchSelectController;
use App\Admin\Http\Resources\BaseSearchSelectResource;
use App\Admin\Repositories\Material\MaterialRepositoryInterface;

class MaterialSearchSelectController extends BaseSearchSelectController
{
    public function __construct(
        MaterialRepositoryInterface $repository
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
            'results' => BaseSearchSelectResource::collection($this->instance),
            'pagination' => [
                'more' => $this->instance->hasMorePages()
            ]
        ];
    }
}
