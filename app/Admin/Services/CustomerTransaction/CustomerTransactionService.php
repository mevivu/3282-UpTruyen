<?php

namespace App\Admin\Services\CustomerTransaction;

use App\Admin\Services\CustomerTransaction\CustomerTransactionServiceInterface;
use  App\Admin\Repositories\CustomerTransaction\CustomerTransactionRepositoryInterface;
use Illuminate\Http\Request;


class CustomerTransactionService implements CustomerTransactionServiceInterface
{

    protected $data;

    protected $repository;

    public function __construct(CustomerTransactionRepositoryInterface $repository)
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
        $this->repository->update($this->data['id'], $this->data);
        return 1;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
