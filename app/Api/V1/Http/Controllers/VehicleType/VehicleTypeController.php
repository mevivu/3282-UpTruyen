<?php

namespace App\Api\V1\Http\Controllers\VehicleType;

use App\Admin\Http\Controllers\Controller;
use App\Api\V1\Http\Resources\VehicleType\VehicleTypeResource;
use App\Api\V1\Repositories\VehicleType\VehicleTypeRepositoryInterface;

/**
 * @group Loại xe
 */
class VehicleTypeController extends Controller
{
    protected $vehicleTypeRepository;

    public function __construct(VehicleTypeRepositoryInterface $vehicleTypeRepository)
    {
        $this->vehicleTypeRepository = $vehicleTypeRepository;
    }

    /**
     * Lấy danh sách tất cả loại xe
     *
     * ? Lấy danh sách tất cả loại xe với thông tin xe
     *
     * @responseFile 200 App/Api/V1/Http/Resources/VehicleType/VehicleTypeResource.json
     */
    public function index()
    {
        $vehicleTypes = $this->vehicleTypeRepository->getAllWithVehicles();

        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => VehicleTypeResource::collection($vehicleTypes)
        ]);
    }

    /**
     * Lấy chi tiết loại xe
     *
     * ? Lấy thông tin chi tiết của một loại xe cụ thể
     *
     * @urlParam id required ID của loại xe
     * @responseFile 200 App/Api/V1/Http/Resources/VehicleType/VehicleTypeResource.json
     */
    public function show($id)
    {
        try {
            $vehicleType = $this->vehicleTypeRepository->getWithVehicles($id);

            return response()->json([
                'status' => 200,
                'message' => __('success'),
                'data' => new VehicleTypeResource($vehicleType)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 404,
                'message' => __('Loại xe không tồn tại')
            ], 404);
        }
    }
}
