<?php

namespace App\Admin\Services\EmployeeEvaluationCriteria;

use App\Admin\Repositories\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaRepositoryInterface;
use App\Admin\Services\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaServiceInterface;
use Illuminate\Http\Request;

class EmployeeEvaluationCriteriaService implements EmployeeEvaluationCriteriaServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(EmployeeEvaluationCriteriaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $instance = $this->repository->create($this->data);
        return $instance;
    }

    public function update(Request $request)
    {
        $this->data = $request->validated();
        $instance = $this->repository->update($this->data['id'], $this->data);
        return $instance;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
