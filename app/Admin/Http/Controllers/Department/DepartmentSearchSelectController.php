<?php

namespace App\Admin\Http\Controllers\Department;

use App\Admin\Http\Controllers\BaseSearchSelectController;
use App\Admin\Repositories\Department\DepartmentRepositoryInterface;
use App\Admin\Http\Resources\Department\DepartmentSearchSelectResource;

class DepartmentSearchSelectController extends BaseSearchSelectController
{
    public function __construct(
        DepartmentRepositoryInterface $repository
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
            'results' => DepartmentSearchSelectResource::collection($this->instance),
            'pagination' => [
                'more' => $this->instance->hasMorePages()
            ]
        ];
    }
}
