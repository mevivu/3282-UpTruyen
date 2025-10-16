<?php

namespace App\Admin\Repositories\EmployeeEvaluationCriteria;

use App\Admin\Repositories\EloquentRepository;
use App\Models\EmployeeEvaluationCriteria;

class EmployeeEvaluationCriteriaRepository extends EloquentRepository implements EmployeeEvaluationCriteriaRepositoryInterface
{
    public function getModel(): string
    {
        return EmployeeEvaluationCriteria::class;
    }
}
