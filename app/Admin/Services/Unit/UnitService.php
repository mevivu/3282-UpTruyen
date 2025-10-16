<?php

namespace App\Admin\Services\Unit;

use App\Admin\Services\Unit\UnitServiceInterface;
use App\Admin\Repositories\Unit\UnitRepositoryInterface;
use Illuminate\Http\Request;

class UnitService implements UnitServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(UnitRepositoryInterface $repository)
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
