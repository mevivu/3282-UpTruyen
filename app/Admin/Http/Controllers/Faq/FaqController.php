<?php

namespace App\Admin\Http\Controllers\Faq;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Faq\FaqRequest;
use App\Admin\Repositories\Faq\FaqRepositoryInterface;
use App\Admin\Services\Faq\FaqServiceInterface;
use App\Admin\DataTables\Faq\FaqDataTable;

class FaqController extends Controller
{
    public function __construct(
        FaqRepositoryInterface $repository,
        FaqServiceInterface $service
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.faq.index',
            'create' => 'admin.faq.create',
            'edit' => 'admin.faq.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.faq.index',
            'create' => 'admin.faq.create',
            'edit' => 'admin.faq.edit',
            'delete' => 'admin.faq.delete'
        ];
    }

    public function index(FaqDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('faq_list')),
            'list' => __('faq_list'),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('faq_list'), route($this->route['index']))->add(__('add')),
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);
        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('faq_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
            ]
        );
    }

    public function store(FaqRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(FaqRequest $request)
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
