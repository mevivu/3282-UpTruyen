<?php

namespace App\Api\V1\Services\Menu;

use App\Api\V1\Services\Menu\MenuServiceInterface;
use  App\Api\V1\Repositories\Menu\MenuRepositoryInterface;
use Illuminate\Http\Request;

class MenuService implements MenuServiceInterface
{

    protected $data;

    protected $repository;

    public function __construct(MenuRepositoryInterface $repository)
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

    public function sort(Request $request)
    {
        $this->data = $request->validated();
        foreach ($this->data['id'] as $key => $id) {
            $this->repository->update($id, [
                'position' => $this->data['position'][$key]
            ]);
        }
        return true;
    }
}
