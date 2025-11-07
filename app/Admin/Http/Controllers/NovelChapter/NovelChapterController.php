<?php

namespace App\Admin\Http\Controllers\NovelChapter;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\NovelChapter\NovelChapterRequest;
use App\Admin\Repositories\NovelChapter\NovelChapterRepositoryInterface;
// use App\Admin\Repositories\NovelChapterCategory\NovelChapterCategoryRepositoryInterface;
use App\Admin\Services\NovelChapter\NovelChapterServiceInterface;
use App\Admin\DataTables\NovelChapter\NovelChapterDataTable;
use App\Enums\NovelChapter\NovelChapterStatus;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
// use App\Models\NovelChapterCategory;
use Illuminate\Http\Request;

class NovelChapterController extends Controller
{
    // protected NovelChapterCategoryRepositoryInterface $novelChapterCategoryRepository;
    // protected NovelChapterCategory $modelCategory;

    public function __construct(
        NovelChapterRepositoryInterface $repository,
        // NovelChapterCategoryRepositoryInterface $novelChapterCategoryRepository,
        NovelChapterServiceInterface $service,
        // NovelChapterCategory $modelCategory,
    ) {

        parent::__construct();
        $this->repository = $repository;
        // $this->novelChapterCategoryRepository = $novelChapterCategoryRepository;
        $this->service = $service;
        // $this->modelCategory = $modelCategory;
    }

    public function getView(): array
    {
        return [
            'index' => 'admin.novels_chapters.index',
            'create' => 'admin.novels_chapters.create',
            'edit' => 'admin.novels_chapters.edit'
        ];
    }

    public function getRoute(): array
    {
        return [
            'index' => 'admin.novel_chapter.index',
            'create' => 'admin.novel_chapter.create',
            'edit' => 'admin.novel_chapter.edit',
            'delete' => 'admin.novel_chapter.delete'
        ];
    }

    public function index(NovelChapterDataTable $dataTable, $id)
    {
        return $dataTable->render($this->view['index'], [
            'status' => NovelChapterStatus::asSelectArray(),
            'breadcrumbs' => $this->crums->add(__('novel_list')),
            'list' => __('novel_list'),
            'id' => $id,
        ]);
    }

    public function create($id): Factory|View|Application
    {
        return view($this->view['create'], [
            'status' => NovelChapterStatus::asSelectArray(),
            'id' => $id,
            'breadcrumbs' => $this->crums->add(
                __('novel_list'),
                route($this->route['index'], $id)
            )->add(__('add')),
            // 'categories' => $this->novelChapterCategoryRepository->getCategory()
        ]);
    }

    public function edit($id, $ids): Factory|View|Application
    {
        $novel = $this->repository->findOrFailWithRelations($ids);

        return view($this->view['edit'], [
            'novel' => $novel,
            'status' => NovelChapterStatus::asSelectArray(),
            'id' => $id,
            'breadcrumbs' => $this->crums->add(
                __('novel_list'),
                route($this->route['index'], [$id, $ids])
            )->add(__('edit')),
            // 'categories' => $this->novelChapterCategoryRepository->getCategory()
        ]);
    }

    public function store(NovelChapterRequest $request, $id): RedirectResponse
    {
        $newId = $this->service->store($request); // lưu chapter mới
        return redirect()->route($this->route['edit'], ['id' => $id, 'ids' => $newId]);
    }
    

    public function update(NovelChapterRequest $request): RedirectResponse
    {
        return $this->handleUpdateResponse($request, function ($request) {
            return $this->service->update($request);
        });
    }

    public function delete($id, $ids): RedirectResponse
    {
        return $this->handleDeleteResponse($ids, function($ids) {
                return $this->service->delete($ids);
            },
            route($this->route['index'], ['id' => $id]), $id
        );
        return $this->handleDeleteResponse($ids, function ($ids) {
            return $this->service->delete($ids);
        }, $this->route['index']);
        
    }
     
}
