<?php

namespace App\Admin\Http\Controllers\Customer;

use App\Admin\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Admin\Http\Requests\Customer\CustomerRequest;
use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Services\Customer\CustomerServiceInterface;
use App\Admin\DataTables\Customer\CustomerDataTable;
use App\Enums\Customer\CustomerGender;
use App\Enums\Customer\CustomerStatus;

class CustomerController extends Controller
{
    public function __construct(
        CustomerRepositoryInterface $repository,
        CustomerServiceInterface $service
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'index' => 'admin.customer.index',
            'create' => 'admin.customer.create',
            'edit' => 'admin.customer.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.customer.index',
            'create' => 'admin.customer.create',
            'edit' => 'admin.customer.edit',
            'delete' => 'admin.customer.delete'
        ];
    }
    public function index(CustomerDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('customer_list')),
            'list' => __('customer_list')
        ]);
    }


    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('customer_list'), route($this->route['index']))->add(__('add')),
            [
                'customer_gender' => CustomerGender::asSelectArray(),
                'statuses' => CustomerStatus::asSelectArray(),
            ]
        );
    }

    public function edit($id)
    {
        $customer = $this->repository->findOrFail($id);
        if (isEmployee() && $customer->admin_id != auth('admin')->id()) {
            return redirect()->route($this->route['index'])->with('error', __('Không có quyền chỉnh sửa khách hàng này'));
        }
        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('customer_list'), route($this->route['index']))->add(__('edit')),
            [
                'customer' => $customer,
                'customer_gender' => CustomerGender::asSelectArray(),
                'statuses' => CustomerStatus::asSelectArray(),
            ]
        );
    }

    public function store(CustomerRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(CustomerRequest $request)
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


    // Lây customer_list xuất ra Json
    public function getCustomers(Request $request)
    {
        $response = $this->service->getCustomers($request);
        return $response;
    }
}
