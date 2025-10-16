<?php

namespace App\Admin\Repositories\AssignmentHistory;

use App\Admin\Repositories\EloquentRepository;
use App\Models\AssignmentHistory;

class AssignmentHistoryRepository extends EloquentRepository implements AssignmentHistoryRepositoryInterface
{
    protected $select = [];

    public function getModel()
    {
        return AssignmentHistory::class;
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }
}
