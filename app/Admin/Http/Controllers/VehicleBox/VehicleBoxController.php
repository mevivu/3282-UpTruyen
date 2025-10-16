<?php

namespace App\Admin\Http\Controllers\VehicleBox;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\VehicleBox\VehicleBoxRequest;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Admin\Repositories\VehicleBox\VehicleBoxRepositoryInterface;
use App\Admin\Services\VehicleBox\VehicleBoxServiceInterface;
use App\Imports\VehicleBoxImport;
use App\Models\VehicleBox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class VehicleBoxController extends Controller
{
    protected $vehicleRepository;

    public function __construct(
        VehicleBoxRepositoryInterface $repository,
        VehicleRepositoryInterface $vehicleRepository,
        VehicleBoxServiceInterface $service
    ) {
        parent::__construct();
        $this->repository = $repository;
        $this->vehicleRepository = $vehicleRepository;
        $this->service = $service;
    }

    public function getView()
    {
        return [
            'create' => 'admin.vehicle_box.create',
            'edit' => 'admin.vehicle_box.edit'
        ];
    }

    public function getRoute()
    {
        return [
            'create' => 'admin.vehicle_box.create',
            'edit' => 'admin.vehicle_box.edit',
            'editVehicle' => 'admin.vehicle.edit',
            'delete' => 'admin.vehicle_box.delete'
        ];
    }

    public function create($vehicle_id)
    {
        $vehicle = $this->vehicleRepository->findOrFail($vehicle_id);
        return view($this->view['create'], compact('vehicle'));
    }

    public function store(VehicleBoxRequest $request)
    {
        $response = $this->service->store($request);
        if ($response) {
            return to_route($this->route['editVehicle'], $response->vehicle_id)->with('success', __('success'));
        }
        return back()->with('error', __('fail'))->withInput();
    }

    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);
        $vehicle = $this->vehicleRepository->findOrFail($instance->vehicle_id);
        return view($this->view['edit'], compact('instance', 'vehicle'));
    }

    public function update(VehicleBoxRequest $request)
    {
        $response = $this->service->update($request);
        if ($response) {
            return to_route($this->route['editVehicle'], $response->vehicle_id)->with('success', __('success'));
        }
        return back()->with('error', __('fail'))->withInput();
    }

    public function delete($vehicle_id, $id)
    {
        $this->service->delete($id);
        return to_route($this->route['editVehicle'], $vehicle_id)->with('success', __('success'));
    }

    public function import(Request $request, $vehicle_id)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $vehicle = $this->vehicleRepository->findOrFail($vehicle_id);

        Excel::import(new VehicleBoxImport($vehicle->id), $request->file('file'));

        return to_route($this->route['editVehicle'], $vehicle->id)->with('success', __('success'));
    }

    public function downloadTemplate($vehicle_id)
    {
        $headers = ['name', 'description', 'price'];
        $csvContent = implode(",", $headers) . "\n";
        $csvContent .= "Thung A,Mieu ta A,1000000\n";
        $csvContent .= "Thung B,Mieu ta B,2000000\n";

        $fileName = 'vehicle_boxes_template.csv';

        return response($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}
