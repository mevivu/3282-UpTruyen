<?php

namespace App\Admin\Http\Controllers\Material;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Material\MaterialRequest;
use App\Admin\Repositories\Material\MaterialRepositoryInterface;
use App\Admin\Repositories\MaterialCategory\MaterialCategoryRepositoryInterface;
use App\Admin\Repositories\Unit\UnitRepositoryInterface;
use App\Admin\Services\Material\MaterialServiceInterface;
use App\Admin\DataTables\Material\MaterialDataTable;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    protected $categoryRepository;
    protected $unitRepository;

    public function __construct(
        MaterialRepositoryInterface $repository,
        MaterialServiceInterface $service,
        MaterialCategoryRepositoryInterface $categoryRepository,
        UnitRepositoryInterface $unitRepository
    ) {

        parent::__construct();

        $this->repository = $repository;
        $this->service = $service;
        $this->categoryRepository = $categoryRepository;
        $this->unitRepository = $unitRepository;
    }

    public function getView()
    {
        return [
            'index' => 'admin.material.index',
            'create' => 'admin.material.create',
            'edit' => 'admin.material.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.material.index',
            'create' => 'admin.material.create',
            'edit' => 'admin.material.edit',
            'delete' => 'admin.material.delete'
        ];
    }

    public function index(MaterialDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('material_list')),
        ]);
    }

    public function indexLowStockOrOutStock(MaterialDataTable $dataTable)
    {
        return $dataTable->with('type', 'in_or_out_stock')->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('Danh sách vật tư sắp hoặc đã hết hàng')),
        ]);
    }

    public function create()
    {
        $categories = $this->categoryRepository->getAll();
        $units = $this->unitRepository->getAll();
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('material_list'), route($this->route['index']))->add(__('add')),
            [
                'categories' => $categories,
                'units' => $units,
            ]
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);
        $categories = $this->categoryRepository->getAll();
        $units = $this->unitRepository->getAll();
        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('material_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'categories' => $categories,
                'units' => $units,
            ]
        );
    }

    public function store(MaterialRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(MaterialRequest $request)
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
