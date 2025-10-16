<?php

namespace App\Admin\Services\ServiceRequest;

use App\Admin\Http\Requests\ServiceRequest\ServiceRequestRequest;
use App\Admin\Repositories\ServiceRequest\ServiceRequestRepositoryInterface;

class ServiceRequestService implements ServiceRequestServiceInterface
{
    protected $data;
    protected $repository;

    public function __construct(ServiceRequestRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(ServiceRequestRequest $request)
    {
        $this->data = $request->validated();
        $instance = $this->repository->create($this->data);
        return $instance;
    }

    public function update(ServiceRequestRequest $request)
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
