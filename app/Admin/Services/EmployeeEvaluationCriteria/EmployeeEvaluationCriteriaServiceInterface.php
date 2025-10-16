<?php

namespace App\Admin\Services\EmployeeEvaluationCriteria;

use Illuminate\Http\Request;

interface EmployeeEvaluationCriteriaServiceInterface
{
    public function store(Request $request);

    public function update(Request $request);

    public function delete($id);
}
