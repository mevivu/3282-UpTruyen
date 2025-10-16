<?php

namespace App\Admin\Http\Controllers\VehicleBox;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Repositories\Vehicle\VehicleRepositoryInterface;
use App\Imports\VehicleBoxImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class VehicleBoxImportController extends Controller
{
    protected $vehicleRepository;

    public function __construct(
        VehicleRepositoryInterface $vehicleRepository
    ) {
        parent::__construct();
        $this->vehicleRepository = $vehicleRepository;
    }

    public function import(Request $request, $vehicle_id)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $vehicle = $this->vehicleRepository->findOrFail($vehicle_id);
        Excel::import(new VehicleBoxImport($vehicle->id), $request->file('file'));

        return response()->json(['success' => true]);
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
