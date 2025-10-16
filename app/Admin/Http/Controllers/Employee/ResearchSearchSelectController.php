<?php

namespace App\Admin\Http\Controllers\Employee;

use App\Admin\Http\Controllers\BaseSearchSelectController;
use App\Admin\Repositories\Employee\EmployeeRepositoryInterface;
use App\Admin\Http\Resources\Employee\EmployeeSearchSelectResource;

class ProcurementSearchSelectController extends BaseSearchSelectController
{
    public function __construct(
        EmployeeRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }

    protected function data()
    {
        $role = $this->request->input('role');
        $roles = $role ? [$role] : ['procurementStaff', 'procurementManager'];

        $this->instance = $this->repository->searchAllLimit(
            $this->request->input('term', ''),
            $roles
        );
    }

    protected function selectResponse()
    {
        $this->instance = [
            'results' => EmployeeSearchSelectResource::collection($this->instance),
            'pagination' => [
                'more' => $this->instance->hasMorePages()
            ]
        ];
    }
}
