<?php

namespace App\Admin\Http\Controllers\Vehicle;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Vehicle\VehicleRequest;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Admin\Services\Vehicle\VehicleServiceInterface;
use App\Admin\DataTables\Vehicle\VehicleDataTable;
use App\Enums\Vehicle\FuelType;
use App\Enums\Vehicle\Transmission;

class VehicleController extends Controller
{
    public function __construct(
        VehicleRepositoryInterface $repository,
        VehicleServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.vehicle.index',
            'create' => 'admin.vehicle.create',
            'edit' => 'admin.vehicle.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.vehicle.index',
            'create' => 'admin.vehicle.create',
            'edit' => 'admin.vehicle.edit',
            'delete' => 'admin.vehicle.delete'
        ];
    }
    public function index(VehicleDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách Xe'))
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('Danh sách Xe'), route($this->route['index']))->add(__('add')),
            []
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('Danh sách Xe'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
            ]
        );
    }
    public function store(VehicleRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(VehicleRequest $request)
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
