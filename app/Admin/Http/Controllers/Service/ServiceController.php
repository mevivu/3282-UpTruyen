<?php

namespace App\Admin\Http\Controllers\Service;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Service\ServiceRequest;
use App\Admin\Repositories\Service\ServiceRepositoryInterface;
use App\Admin\Services\Service\ServiceServiceInterface;
use App\Admin\DataTables\Service\ServiceDataTable;
use App\Enums\Service\ServiceType;
use App\Models\Service;
use App\Models\Vehicle;

class ServiceController extends Controller
{
    public function __construct(
        ServiceRepositoryInterface $repository,
        ServiceServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.service.index',
            'create' => 'admin.service.create',
            'edit' => 'admin.service.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.service.index',
            'create' => 'admin.service.create',
            'edit' => 'admin.service.edit',
            'delete' => 'admin.service.delete'
        ];
    }

    public function index(ServiceDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('service_list')),
            'list' => __('service_list'),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('service_list'), route($this->route['index']))->add(__('add')),
            [
                'types' => ServiceType::asSelectArray(),
            ]
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('service_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'types' => ServiceType::asSelectArray(),
            ]
        );
    }

    public function store(ServiceRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(ServiceRequest $request)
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
