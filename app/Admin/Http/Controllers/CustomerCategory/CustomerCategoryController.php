<?php

namespace App\Admin\Http\Controllers\CustomerCategory;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\CustomerCategory\CustomerCategoryRequest;
use App\Admin\Repositories\CustomerCategory\CustomerCategoryRepositoryInterface;
use App\Admin\Services\CustomerCategory\CustomerCategoryServiceInterface;
use App\Admin\DataTables\CustomerCategory\CustomerCategoryDataTable;

class CustomerCategoryController extends Controller
{
    public function __construct(
        CustomerCategoryRepositoryInterface $repository,
        CustomerCategoryServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.customer_category.index',
            'create' => 'admin.customer_category.create',
            'edit' => 'admin.customer_category.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.customer_category.index',
            'create' => 'admin.customer_category.create',
            'edit' => 'admin.customer_category.edit',
            'delete' => 'admin.customer_category.delete'
        ];
    }
    public function index(CustomerCategoryDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách loại khách hàng'))
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('Danh sách loại khách hàng'), route($this->route['index']))->add(__('add')),
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('Danh sách loại Khách hàng'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
            ]
        );
    }
    public function store(CustomerCategoryRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(CustomerCategoryRequest $request)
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
