<?php

namespace App\Admin\Http\Controllers\ServiceRequest;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\ServiceRequest\ServiceRequestRequest;
use App\Admin\Repositories\ServiceRequest\ServiceRequestRepositoryInterface;
use App\Admin\Repositories\Service\ServiceRepositoryInterface;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Admin\Services\ServiceRequest\ServiceRequestServiceInterface;
use App\Admin\DataTables\ServiceRequest\ServiceRequestDataTable;
use App\Enums\ServiceRequest\ServiceRequestStatus;

class ServiceRequestController extends Controller
{
    protected $vehicleRepository;
    protected $serviceRepository;

    public function __construct(
        ServiceRequestRepositoryInterface $repository,
        ServiceRequestServiceInterface $service,
        VehicleRepositoryInterface $vehicleRepository,
        ServiceRepositoryInterface $serviceRepository
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
        $this->vehicleRepository = $vehicleRepository;
        $this->serviceRepository = $serviceRepository;
    }

    public function getView()
    {
        return [
            'index' => 'admin.service_request.index',
            'create' => 'admin.service_request.create',
            'edit' => 'admin.service_request.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.service_request.index',
            'create' => 'admin.service_request.create',
            'edit' => 'admin.service_request.edit',
            'delete' => 'admin.service_request.delete'
        ];
    }

    public function index(ServiceRequestDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('service_request_list')),
            'list' => __('service_request_list'),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('service_request_list'), route($this->route['index']))->add(__('add')),
            []
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('service_request_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'statuses' => ServiceRequestStatus::asSelectArray(),
            ]
        );
    }

    public function store(ServiceRequestRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(ServiceRequestRequest $request)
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
