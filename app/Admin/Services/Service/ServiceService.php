<?php

namespace App\Admin\Services\Service;

use App\Admin\Http\Requests\Service\ServiceRequest;
use App\Admin\Repositories\Service\ServiceRepositoryInterface;

class ServiceService implements ServiceServiceInterface
{
    protected $data;
    protected $repository;

    public function __construct(ServiceRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(ServiceRequest $request)
    {
        $this->data = $request->validated();
        $instance = $this->repository->create($this->data);
        if (isset($this->data['material_id'])) {
            $instance->materials()->attach($this->data['material_id']);
        } else {
            $instance->materials()->detach();
        }
        return $instance;
    }

    public function update(ServiceRequest $request)
    {
        $this->data = $request->validated();
        $instance = $this->repository->update($this->data['id'], $this->data);
        if (isset($this->data['material_id'])) {
            $instance->materials()->sync($this->data['material_id']);
        } else {
            $instance->materials()->detach();
        }
        return $instance;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
