<?php

namespace App\Api\V1\Http\Controllers\Vehicle;

use App\Admin\Http\Controllers\Controller;
use App\Api\V1\Http\Resources\Vehicle\VehicleResource;
use App\Api\V1\Repositories\Vehicle\VehicleRepositoryInterface;
use Illuminate\Http\Request;

/**
 * @group Xe
 */
class VehicleController extends Controller
{
    protected $vehicleRepository;

    public function __construct(VehicleRepositoryInterface $vehicleRepository)
    {
        $this->vehicleRepository = $vehicleRepository;
    }

    /**
     * Lấy chi tiết xe
     *
     * ? Lấy thông tin chi tiết của một xe cụ thể
     *
     * @urlParam id required ID của xe
     * @responseFile 200 App/Api/V1/Http/Resources/Vehicle/VehicleResource.json
     */
    public function show($id)
    {
        return $this->handleApiResponse(
            function () use ($id) {
                return $this->vehicleRepository->getWithDetails($id);
            },
            function ($vehicle) {
                return new VehicleResource($vehicle);
            },
        );
    }

    /**
     * Xe của tôi
     *
     * ? Lấy danh sách xe của tôi
     *
     * @queryParam name string
     * Tên dòng xe. Example: SUV
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Vehicle/VehicleResource.json
     */
    public function myVehicles(Request $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->vehicleRepository->getMyVehicles($request);
            },
            function ($vehicles) {
                return VehicleResource::collection($vehicles);
            },
        );
    }
}
