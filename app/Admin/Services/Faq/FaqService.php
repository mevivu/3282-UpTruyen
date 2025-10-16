<?php

namespace App\Admin\Services\Faq;

use App\Admin\Repositories\Faq\FaqRepositoryInterface;
use Illuminate\Http\Request;

class FaqService implements FaqServiceInterface
{
    protected $data;
    protected $repository;

    public function __construct(FaqRepositoryInterface $repository)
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
