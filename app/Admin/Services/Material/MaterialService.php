<?php

namespace App\Admin\Services\Material;

use App\Admin\Repositories\Material\MaterialRepositoryInterface;
use Illuminate\Http\Request;

class MaterialService implements MaterialServiceInterface
{
    protected $data;

    protected $repository;

    public function __construct(MaterialRepositoryInterface $repository)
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
