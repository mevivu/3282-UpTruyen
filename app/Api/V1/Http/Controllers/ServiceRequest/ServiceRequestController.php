<?php

namespace App\Api\V1\Http\Controllers\ServiceRequest;

use App\Admin\Http\Controllers\Controller;
use App\Api\V1\Http\Requests\ServiceRequest\MaintenanceRequest;
use App\Api\V1\Http\Requests\ServiceRequest\RepairRequest;
use App\Api\V1\Http\Requests\ServiceRequest\WarrantyRequest;
use App\Api\V1\Http\Resources\ServiceRequest\ServiceRequestResource;
use App\Api\V1\Repositories\ServiceRequest\ServiceRequestRepositoryInterface;
use App\Api\V1\Services\ServiceRequest\ServiceRequestServiceInterface;

/**
 * @group Yêu cầu dịch vụ
 */
class ServiceRequestController extends Controller
{
    protected $serviceRequestRepository;
    protected $serviceRequestService;

    public function __construct(
        ServiceRequestRepositoryInterface $serviceRequestRepository,
        ServiceRequestServiceInterface $serviceRequestService
    ) {
        $this->serviceRequestRepository = $serviceRequestRepository;
        $this->serviceRequestService = $serviceRequestService;
    }

    /**
     * Tạo yêu cầu bảo hành
     *
     * ? Tạo yêu cầu bảo hành mới cho xe
     *
     * @bodyParam vehicle_id integer required ID của xe. Example: 1
     * @bodyParam date string required Ngày hẹn bảo hành. Example: 2024-01-15 10:00:00
     * @bodyParam images array optional Mảng ảnh base64. Example: ["data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD..."]
     * @bodyParam note string optional Ghi chú. Example: Cần kiểm tra động cơ
     * @bodyParam vehicle_condition_note string optional Ghi chú tình trạng xe. Example: Xe có tiếng kêu lạ
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/ServiceRequest/WarrantyResource.json
     */
    public function storeWarranty(WarrantyRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->serviceRequestService->storeWarranty($request);
            },
            function ($serviceRequest) {
                return new ServiceRequestResource($serviceRequest);
            },
        );
    }

    /**
     * Tạo yêu cầu sửa chữa
     *
     * ? Tạo yêu cầu sửa chữa mới cho xe
     *
     * @bodyParam vehicle_id integer required ID của xe. Example: 1
     * @bodyParam date string required Ngày hẹn sửa chữa. Example: 2024-01-15 10:00:00
     * @bodyParam images array optional Mảng ảnh base64. Example: ["data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD..."]
     * @bodyParam note string optional Ghi chú. Example: Cần kiểm tra động cơ
     * @bodyParam vehicle_condition_note string optional Ghi chú tình trạng xe. Example: Xe có tiếng kêu lạ
     * @bodyParam service_id array required ID của dịch vụ. Example: [1, 2]
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/ServiceRequest/WarrantyResource.json
     */
    public function storeRepair(RepairRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->serviceRequestService->storeRepair($request);
            },
            function ($serviceRequest) {
                return new ServiceRequestResource($serviceRequest);
            },
        );
    }

    /**
     * Tạo yêu cầu bảo dưỡng
     *
     * ? Tạo yêu cầu bảo dưỡng mới cho xe
     *
     * @bodyParam vehicle_id integer required ID của xe. Example: 1
     * @bodyParam date string required Ngày hẹn bảo dưỡng. Example: 2024-01-15 10:00:00
     * @bodyParam images array optional Mảng ảnh base64. Example: ["data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD..."]
     * @bodyParam note string optional Ghi chú. Example: Cần kiểm tra động cơ
     * @bodyParam vehicle_condition_note string optional Ghi chú tình trạng xe. Example: Xe có tiếng kêu lạ
     * @bodyParam service_id array required ID của dịch vụ. Example: [1, 2]
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/ServiceRequest/WarrantyResource.json
     */
    public function storeMaintenance(MaintenanceRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->serviceRequestService->storeMaintenance($request);
            },
            function ($serviceRequest) {
                return new ServiceRequestResource($serviceRequest);
            },
        );
    }

    /**
     * Lấy chi tiết yêu cầu bảo hành
     *
     * ? Lấy thông tin chi tiết của một yêu cầu bảo hành
     *
     * @urlParam id required ID của yêu cầu dịch vụ
     * @responseFile 200 App/Api/V1/Http/Resources/ServiceRequest/WarrantyResource.json
     */
    public function show($id)
    {
        return $this->handleApiResponse(
            function () use ($id) {
                return $this->serviceRequestRepository->getWithDetails($id);
            },
            function ($serviceRequest) {
                return new ServiceRequestResource($serviceRequest);
            },
        );
    }

    /**
     * Yêu cầu của tôi
     *
     * ? Lấy danh sách yêu cầu của tôi
     *
     * <b>Trạng thái yêu cầu (status) bao gồm:</b>
     * - pending: Chưa xử lý
     * - approved: Đã duyệt
     * - completed: Đã hoàn thành
     * - rejected: Đã hủy
     *
     * @queryParam status string
     * Trạng thái yêu cầu. Example: pending
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/ServiceRequest/WarrantyResource.json
     */
    public function myServiceRequests(WarrantyRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->serviceRequestRepository->getMyServiceRequests($request);
            },
            function ($serviceRequests) {
                return ServiceRequestResource::collection($serviceRequests);
            },
        );
    }

    /**
     * Hủy yêu cầu
     *
     * ? Hủy yêu cầu của khách hàng (chuyển status sang Rejected)
     *
     * @urlParam id required ID của yêu cầu. Example: 1
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/ServiceRequest/WarrantyResource.json
     */
    public function cancel(WarrantyRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->serviceRequestService->cancel($request->id);
            },
        );
    }
}
