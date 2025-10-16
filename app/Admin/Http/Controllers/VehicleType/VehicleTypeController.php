<?php

namespace App\Admin\Http\Controllers\VehicleType;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\VehicleType\VehicleTypeRequest;
use App\Admin\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Admin\Services\VehicleType\VehicleTypeServiceInterface;
use App\Admin\DataTables\VehicleType\VehicleTypeDataTable;
use App\Enums\Vehicle\FuelType;
use App\Enums\Vehicle\Transmission;

class VehicleTypeController extends Controller
{
    public function __construct(
        VehicleTypeRepositoryInterface $repository,
        VehicleTypeServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.vehicle_type.index',
            'create' => 'admin.vehicle_type.create',
            'edit' => 'admin.vehicle_type.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.vehicle_type.index',
            'create' => 'admin.vehicle_type.create',
            'edit' => 'admin.vehicle_type.edit',
            'delete' => 'admin.vehicle_type.delete'
        ];
    }
    public function index(VehicleTypeDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách loại phương tiện'))
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('Danh sách loại phương tiện'), route($this->route['index']))->add(__('add')),
            [
                'fuel_types' => FuelType::asSelectArray(),
                'transmissions' => Transmission::asSelectArray(),
            ]
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('Danh sách loại phương tiện'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'fuel_types' => FuelType::asSelectArray(),
                'transmissions' => Transmission::asSelectArray(),
            ]
        );
    }
    public function store(VehicleTypeRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(VehicleTypeRequest $request)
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
