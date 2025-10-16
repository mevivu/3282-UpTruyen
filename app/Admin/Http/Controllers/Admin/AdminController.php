<?php

namespace App\Admin\Http\Controllers\Admin;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Admin\AdminRequest;
use App\Admin\Repositories\Admin\AdminRepositoryInterface;
use App\Admin\Services\Admin\AdminServiceInterface;
use App\Admin\DataTables\Admin\AdminDataTable;
use App\Enums\Admin\AdminGender;

class AdminController extends Controller
{
    public function __construct(
        AdminRepositoryInterface $repository,
        AdminServiceInterface $service
    ) {

        parent::__construct();

        $this->repository = $repository;

        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.admins.index',
            'create' => 'admin.admins.create',
            'edit' => 'admin.admins.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.admin.index',
            'create' => 'admin.admin.create',
            'edit' => 'admin.admin.edit',
            'delete' => 'admin.admin.delete'
        ];
    }
    public function index(AdminDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('user_list')),
            'list' => __('user_list')
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('user_list'), route($this->route['index']))->add(__('add')),
            [
                'roles' => $this->repository->getAllRolesByGuardName('admin'),
                'admin_gender' => AdminGender::asSelectArray(),
            ]
        );
    }

    public function edit($id)
    {

        $instance = $this->repository->findOrFail($id);

        $roles = $this->repository->getAllRolesByGuardName('admin');
        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('user_list'), route($this->route['index']))->add(__('edit')),
            [
                'admin' => $instance,
                'admin_gender' => AdminGender::asSelectArray(),
                'roles' => $roles,
            ]
        );
    }

    public function store(AdminRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }


    public function update(AdminRequest $request)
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
