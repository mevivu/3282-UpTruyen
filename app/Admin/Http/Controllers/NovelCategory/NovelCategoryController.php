<?php

namespace App\Admin\Http\Controllers\NovelCategory;

use App\Admin\DataTables\NovelCategory\NovelCategoryDataTable;
use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\NovelCategory\NovelCategoryRequest;
use App\Admin\Repositories\NovelCategory\NovelCategoryRepositoryInterface;
use App\Admin\Services\NovelCategory\NovelCategoryServiceInterface;
use App\Enums\NovelCategory\NovelCategoryStatus;
use App\Models\Novel;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NovelCategoryController extends Controller
{
    public function __construct(
        NovelCategoryRepositoryInterface $repository,
        NovelCategoryServiceInterface    $service
    ) {

        parent::__construct();

        $this->repository = $repository;

        $this->service = $service;
    }

    public function getView(): array
    {
        return [
            'index' => 'admin.novels_categories.index',
            'create' => 'admin.novels_categories.create',
            'edit' => 'admin.novels_categories.edit'
        ];
    }

    public function getRoute(): array
    {
        return [
            'index' => 'admin.novel_category.index',
            'create' => 'admin.novel_category.create',
            'edit' => 'admin.novel_category.edit',
            'delete' => 'admin.novel_category.delete'
        ];
    }

    public function index(NovelCategoryDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('novel_category_list')),
            'list' => __('novel_category_list')
        ]);
    }



    public function create(): Factory|View|Application
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('novel_category_list'), route($this->route['index']))->add(__('add')),
            [
                'status' => NovelCategoryStatus::asSelectArray(),
            ]
        );
    }

    public function edit($id): Factory|View|Application
    {
        $instance = $this->repository->findOrFail($id);

        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('novel_category_list'), route($this->route['index']))->add(__('edit')),
            [
                'category' => $instance,
                'status' => NovelCategoryStatus::asSelectArray(),
            ]
        );
    }


    public function store(NovelCategoryRequest $request): RedirectResponse
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['index'], $this->route['edit']);
    }


    public function update(NovelCategoryRequest $request): RedirectResponse
    {
        return $this->handleUpdateResponse($request, function ($request) {
            return $this->service->update($request);
        });
    }

    public function delete($id): RedirectResponse
    {
        return $this->handleDeleteResponse($id, function ($id) {
            return $this->service->delete($id);
        }, $this->route['index']);
    }

}
