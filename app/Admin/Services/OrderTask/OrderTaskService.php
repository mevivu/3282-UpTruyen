<?php

namespace App\Admin\Services\OrderTask;

use App\Admin\Repositories\OrderTask\OrderTaskRepositoryInterface;
use Illuminate\Http\Request;

class OrderTaskService implements OrderTaskServiceInterface
{
    protected $data;
    protected $repository;

    public function __construct(OrderTaskRepositoryInterface $repository)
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
}
