<?php

namespace App\Admin\Services\AssignmentHistory;

use App\Admin\Repositories\AssignmentHistory\AssignmentHistoryRepositoryInterface;
use Illuminate\Http\Request;

class AssignmentHistoryService implements AssignmentHistoryServiceInterface
{
    protected $repository;

    protected $data;

    public function __construct(AssignmentHistoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        return $this->repository->create($this->data);
    }

    public function update(Request $request)
    {
        $this->data = $request->validated();
        return $this->repository->update($this->data['id'], $this->data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
