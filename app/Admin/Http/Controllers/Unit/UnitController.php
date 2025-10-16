<?php

namespace App\Admin\Http\Controllers\Unit;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Unit\UnitRequest;
use App\Admin\Repositories\Unit\UnitRepositoryInterface;
use App\Admin\Services\Unit\UnitServiceInterface;
use App\Admin\DataTables\Unit\UnitDataTable;

class UnitController extends Controller
{
    public function __construct(
        UnitRepositoryInterface $repository,
        UnitServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.unit.index',
            'create' => 'admin.unit.create',
            'edit' => 'admin.unit.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.unit.index',
            'create' => 'admin.unit.create',
            'edit' => 'admin.unit.edit',
            'delete' => 'admin.unit.delete'
        ];
    }
    public function index(UnitDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('unit_list')),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('unit_list'), route($this->route['index']))->add(__('add')),
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('unit_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
            ]
        );
    }
    public function store(UnitRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(UnitRequest $request)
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
