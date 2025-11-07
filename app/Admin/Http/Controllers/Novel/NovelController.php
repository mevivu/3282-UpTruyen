<?php

namespace App\Admin\Http\Controllers\Novel;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Novel\NovelRequest;
use App\Admin\Repositories\Novel\NovelRepositoryInterface;
use App\Admin\Repositories\NovelCategory\NovelCategoryRepositoryInterface;
use App\Admin\Services\Novel\NovelServiceInterface;
use App\Admin\DataTables\Novel\NovelDataTable;
use App\Enums\Novel\NovelStatus;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\NovelCategory;
use Illuminate\Http\Request;

class NovelController extends Controller
{
    protected NovelCategoryRepositoryInterface $novelCategoryRepository;
    protected NovelCategory $modelCategory;

    public function __construct(
        NovelRepositoryInterface $repository,
        NovelCategoryRepositoryInterface $novelCategoryRepository,
        NovelServiceInterface $service,
        NovelCategory $modelCategory,
    ) {

        parent::__construct();
        $this->repository = $repository;
        $this->novelCategoryRepository = $novelCategoryRepository;
        $this->service = $service;
        $this->modelCategory = $modelCategory;
    }

    public function getView(): array
    {
        return [
            'index' => 'admin.novels.index',
            'create' => 'admin.novels.create',
            'edit' => 'admin.novels.edit'
        ];
    }

    public function getRoute(): array
    {
        return [
            'index' => 'admin.novel.index',
            'create' => 'admin.novel.create',
            'edit' => 'admin.novel.edit',
            'delete' => 'admin.novel.delete'
        ];
    }

    public function index(NovelDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'status' => NovelStatus::asSelectArray(),
            'breadcrumbs' => $this->crums->add(__('novel_list')),
            'list' => __('novel_list')
        ]);
    }

    public function create(): Factory|View|Application
    {

        return view($this->view['create'], [
            'status' => NovelStatus::asSelectArray(),
            'breadcrumbs' => $this->crums->add(
                __('novel_list'),
                route($this->route['index'])
            )->add(__('add')),
            'categories' => $this->novelCategoryRepository->getCategory()
        ]);
    }

    public function edit($id): Factory|View|Application
    {
        $novel = $this->repository->findOrFailWithRelations($id);


        return view($this->view['edit'], [
            'novel' => $novel,
            'status' => NovelStatus::asSelectArray(),
            'breadcrumbs' => $this->crums->add(
                __('novel_list'),
                route($this->route['index'])
            )->add(__('edit')),
            'categories' => $this->novelCategoryRepository->getCategory()
        ]);
    }

    public function store(NovelRequest $request): RedirectResponse
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(NovelRequest $request): RedirectResponse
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
