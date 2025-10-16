<?php

namespace App\Admin\Http\Controllers\Brand;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Brand\BrandRequest;
use App\Admin\Repositories\Brand\BrandRepositoryInterface;
use App\Admin\Services\Brand\BrandServiceInterface;
use App\Admin\DataTables\Brand\BrandDataTable;

class BrandController extends Controller
{
    public function __construct(
        BrandRepositoryInterface $repository,
        BrandServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.brand.index',
            'create' => 'admin.brand.create',
            'edit' => 'admin.brand.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.brand.index',
            'create' => 'admin.brand.create',
            'edit' => 'admin.brand.edit',
            'delete' => 'admin.brand.delete'
        ];
    }
    public function index(BrandDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách thương hiệu')),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('Danh sách thương hiệu'), route($this->route['index']))->add(__('add')),
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('Danh sách thương hiệu'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
            ]
        );
    }
    public function store(BrandRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(BrandRequest $request)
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
