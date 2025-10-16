<?php

namespace App\Admin\Http\Controllers\MaterialCategory;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\MaterialCategory\MaterialCategoryRequest;
use App\Admin\Repositories\MaterialCategory\MaterialCategoryRepositoryInterface;
use App\Admin\Services\MaterialCategory\MaterialCategoryServiceInterface;
use App\Admin\DataTables\MaterialCategory\MaterialCategoryDataTable;

class MaterialCategoryController extends Controller
{
    public function __construct(
        MaterialCategoryRepositoryInterface $repository,
        MaterialCategoryServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.material_category.index',
            'create' => 'admin.material_category.create',
            'edit' => 'admin.material_category.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.material_category.index',
            'create' => 'admin.material_category.create',
            'edit' => 'admin.material_category.edit',
            'delete' => 'admin.material_category.delete'
        ];
    }
    public function index(MaterialCategoryDataTable $dataTable)
    {

        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('material_category_list')),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('material_category_list'), route($this->route['index']))->add(__('add')),
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('material_category_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
            ]
        );
    }
    public function store(MaterialCategoryRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(MaterialCategoryRequest $request)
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
