<?php

namespace App\Admin\Services\VehicleBox;

use App\Admin\Repositories\VehicleBox\VehicleBoxRepositoryInterface;
use Illuminate\Http\Request;

class VehicleBoxService implements VehicleBoxServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(VehicleBoxRepositoryInterface $repository)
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
