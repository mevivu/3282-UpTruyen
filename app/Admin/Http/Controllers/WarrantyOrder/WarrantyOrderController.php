<?php

namespace App\Admin\Http\Controllers\WarrantyOrder;

use App\Admin\DataTables\WarrantyOrder\WarrantyOrderDataTable;
use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\WarrantyOrder\WarrantyOrderRequest;
use App\Admin\Repositories\Customer\CustomerRepositoryInterface;
use App\Admin\Repositories\Material\MaterialRepositoryInterface;
use App\Admin\Repositories\Service\ServiceRepositoryInterface;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Admin\Repositories\WarrantyOrder\WarrantyOrderRepositoryInterface;
use App\Admin\Services\WarrantyOrder\WarrantyOrderServiceInterface;
use App\Enums\MaintenanceOrder\MaintenanceOrderPaymentMethod;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Material;
use App\Models\Vehicle;

class WarrantyOrderController extends Controller
{
    protected $customerRepository;
    protected $serviceRepository;
    protected $vehicleRepository;
    protected $materialRepository;

    public function __construct(
        WarrantyOrderRepositoryInterface $repository,
        WarrantyOrderServiceInterface $service,
        CustomerRepositoryInterface $customerRepository,
        ServiceRepositoryInterface $serviceRepository,
        VehicleRepositoryInterface $vehicleRepository,
        MaterialRepositoryInterface $materialRepository,
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->service = $service;
        $this->customerRepository = $customerRepository;
        $this->serviceRepository = $serviceRepository;
        $this->vehicleRepository = $vehicleRepository;
        $this->materialRepository = $materialRepository;
    }

    public function getView()
    {
        return [
            'index' => 'admin.warranty_order.index',
            'create' => 'admin.warranty_order.create',
            'edit' => 'admin.warranty_order.edit',
        ];
    }

    public function getRoute()
    {
        return [
            'index' => 'admin.warranty_order.index',
            'create' => 'admin.warranty_order.create',
            'edit' => 'admin.warranty_order.edit',
            'delete' => 'admin.warranty_order.delete',
        ];
    }

    public function index(WarrantyOrderDataTable $dataTable)
    {
        return $dataTable->render($this->view['index'], [
            'breadcrumbs' => $this->crums->add(__('warranty_order_list')),
        ]);
    }

    public function create()
    {
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('warranty_order_list'), route($this->route['index']))->add(__('add')),
            [
                'payment_methods' => MaintenanceOrderPaymentMethod::asSelectArray(),
            ]
        );
    }

    public function createByServiceRequest($serviceRequestId)
    {
        $exist = $this->repository->findByField('service_request_id', $serviceRequestId);

        if ($exist) {
            abort(400, 'Đã có đơn cho yêu cầu này');
        }
        return $this->renderView(
            $this->view['create'],
            $this->crums->add(__('maintenance_order_list'), route($this->route['index']))->add(__('add')),
            [
                'payment_methods' => MaintenanceOrderPaymentMethod::asSelectArray(),
                'service_request_id' => $serviceRequestId,
            ]
        );
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);
        return $this->renderView(
            $this->view['edit'],
            $this->crums->add(__('warranty_order_list'), route($this->route['index']))->add(__('edit')),
            [
                'instance' => $instance,
                'vehicles' => Vehicle::where('customer_id', $instance->customer_id)->get(),
                'payment_methods' => MaintenanceOrderPaymentMethod::asSelectArray(),
            ]
        );
    }

    public function store(WarrantyOrderRequest $request)
    {
        return $this->handleStoreResponse($request, function ($request) {
            return $this->service->store($request);
        }, $this->route['edit']);
    }

    public function update(WarrantyOrderRequest $request)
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

    public function getServiceByVehicleIdAndType($vehicleId, $type)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);
        $services = Service::where('vehicle_type_id', $vehicle->vehicle_type_id)->where('type', $type)->get();
        return response()->json($services);
    }

    public function getVehicleByCustomerId($customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $vehicles = Vehicle::where('customer_id', $customer->id)->get();
        return response()->json($vehicles);
    }

    public function getMaterialByServiceId($serviceIds)
    {
        $serviceIds = explode(',', $serviceIds);
        $services = Service::whereIn('id', $serviceIds)->with('materials')->get();
        $materials = $services->pluck('materials')->flatten();
        return response()->json($materials);
    }
}
