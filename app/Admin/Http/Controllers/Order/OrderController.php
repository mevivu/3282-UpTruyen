<?php

namespace App\Admin\Http\Controllers\Order;

use App\Admin\DataTables\Order\OrderDataTable;
use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Order\OrderRequest;
use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Admin\Repositories\Order\OrderRepositoryInterface;
use App\Admin\Services\Order\OrderServiceInterface;
use App\Enums\MaintenanceOrder\MaintenanceOrderPaymentMethod;
use App\Enums\Order\OrderType;
use App\Enums\Order\OrderStatus;
use App\Enums\Payment\PaymentStatus;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\VehicleBox;

class OrderController extends Controller
{
    protected $customerRepository;
    protected $vehicleRepository;

    public function __construct(
        OrderRepositoryInterface $repository,
        OrderServiceInterface $service,
        CustomerRepositoryInterface $customerRepository,
        VehicleRepositoryInterface $vehicleRepository,
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
        $this->customerRepository = $customerRepository;
        $this->vehicleRepository = $vehicleRepository;
    }

    public function getView()
    {
        return [
            'index' => 'admin.order.index',
            'create' => 'admin.order.create',
            'edit' => 'admin.order.edit',
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.order.index',
            'create' => 'admin.order.create',
            'edit' => 'admin.order.edit',
            'delete' => 'admin.order.delete',
        ];
    }

    public function index(OrderDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('order_list')),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('order_list'), route($this->route['index']))->add(__('add')),
            [
                'order_types' => OrderType::asSelectArray(),
                'order_statuses' => OrderStatus::asSelectArray(),
                'vehicles' => Vehicle::whereNull('customer_id')->get(),
                'payment_status' => PaymentStatus::asSelectArray(),
                'payment_methods' => MaintenanceOrderPaymentMethod::asSelectArray(),
            ]
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        if (isEmployee() && $instance->admin_id != auth('admin')->id()) {
            abort(403);
        }
        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('order_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'vehicles' => Vehicle::where('customer_id', $instance->customer_id)->get(),
                'order_types' => OrderType::asSelectArray(),
                'order_statuses' => OrderStatus::asSelectArray(),
                'vehicles' => Vehicle::whereNull('customer_id')->get(),
                'payment_status' => PaymentStatus::asSelectArray(),
                'payment_methods' => MaintenanceOrderPaymentMethod::asSelectArray(),
            ]
        );
    }

    public function store(OrderRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(OrderRequest $request)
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

    public function getVehicleByCustomerId($customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $vehicles = Vehicle::where('customer_id', $customer->id)->get();
        return response()->json($vehicles);
    }

    public function getVehicleBoxesByVehicleId($vehicleId)
    {
        $boxes = VehicleBox::where('vehicle_id', $vehicleId)
            ->where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get(['id', 'name', 'price', 'description']);
        return response()->json($boxes);
    }

    public function sendRequest($id)
    {
        $result = $this->service->sendRequest($id);
        if ($result) {
            return back()->with('success', __('success'));
        }
        return back()->with('error', __('fail'));
    }
}
