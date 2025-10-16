<?php

namespace App\Admin\Http\Controllers\Supplier;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Supplier\SupplierRequest;
use App\Admin\Repositories\Supplier\SupplierRepositoryInterface;
use App\Admin\Services\Supplier\SupplierServiceInterface;
use App\Admin\DataTables\Supplier\SupplierDataTable;

class SupplierController extends Controller
{
    public function __construct(
        SupplierRepositoryInterface $repository,
        SupplierServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.supplier.index',
            'create' => 'admin.supplier.create',
            'edit' => 'admin.supplier.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.supplier.index',
            'create' => 'admin.supplier.create',
            'edit' => 'admin.supplier.edit',
            'delete' => 'admin.supplier.delete'
        ];
    }
    public function index(SupplierDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('supplier_list')),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('supplier_list'), route($this->route['index']))->add(__('add')),
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('supplier_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
            ]
        );
    }
    public function store(SupplierRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(SupplierRequest $request)
    {
        return $this->handleUpdateResponse($request, function ($request) {
            return $this->service->update($request);
        });
    }

    public function delete($id)
    {
        return $this->handleDeleteResponse($id, function ($id) {
            return $this->service->delete($id);
        }, $this->route['index']);
    }
}
