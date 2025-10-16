<?php

namespace App\Api\V1\Http\Controllers\Notification;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Services\Notification\NotificationServiceInterface;
use App\Admin\Traits\AuthService;
use App\Api\V1\Http\Resources\Notification\NotificationResource;
use App\Api\V1\Http\Resources\Notification\NotificationDetailResource;
use App\Api\V1\Repositories\Notification\NotificationRepositoryInterface;
use App\Api\V1\Support\Response;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Thông báo
 */

class NotificationController extends Controller
{
    use ApiResponse, Response, AuthService;

    public function __construct(
        NotificationRepositoryInterface $repository,
        NotificationServiceInterface $service,

    ) {
        $this->repository = $repository;
        $this->service = $service;
    }
    /**
     * Chi tiết thông báo
     *
     * ? Lấy chi tiết thông báo.
     *
     * @pathParam id integer required
     * id thông báo. Example: 1
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Notification/ShowNotificationResource.json
     */
    public function detail($id): JsonResponse
    {
        $note = $this->repository->find($id);
        if ($note) {
            $note->markAsRead();
        }

        if (!$note) {
            return response()->json(['status' => 404, 'message' => __('not_found')], 404);
        }

        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => new NotificationDetailResource($note),
        ]);
    }
    /**
     * Danh sách thông báo
     *
     * ? Lấy danh sách thông báo.
     *
     * @queryParam page integer
     * Số lượng bài viết muốn lấy mỗi chuyên mục. Example: 1
     *
     * @queryParam limit integer
     * Số lượng bài viết muốn lấy mỗi chuyên mục. Example: 4
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Notification/AllNotificationResource.json
     */
    public function getNotifications(): JsonResponse
    {
        $notifications = $this->repository->getQueryBuilder()
            ->where('customer_id', auth('customer')->user()->id)
            ->paginate(request('limit', 10), ['*'], 'page', request('page', 1));
        return $this->jsonResponseSuccess(new NotificationResource($notifications));
    }

    /**
     * Đọc tất cả thông báo
     *
     * ? Dùng để đọc tất cả thông báo.
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function updateAllStatusRead(): JsonResponse
    {
        $notifications = $this->repository->getQueryBuilder()
            ->where('customer_id', auth('customer')->user()->id)
            ->get();
        foreach ($notifications as $notification) {
            $notification->markAsRead();
        }
        return $this->jsonResponseSuccess(null);
    }

    /**
     * Cập nhật device_token.
     *
     * ? API này dùng để cập nhật device_token
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @bodyParam device_token string required
     * Device Token. Example: fKyIN9ACdV873pS0aOUrSi:APA91bHED_QSz3XnUSMQst7jtTQPLZEwkEn-CbTLnYWCxuwg-2xx2xEZO1fpltclMG0zVxKdkOMMzlx0taaxGu6HiWfYLVFJkVWeaMQRAnGsL65-O5OTbIIfs1j3ntpNakLQhc4KtVSB
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function updateDeviceToken(Request $request)
    {
        return $this->service->updateDeviceToken($request);
    }

    /**
     * Xoá thông báo.
     *
     * ? API này dùng để xoá thông báo
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @pathParam id integer required
     * id thông báo. Example: 1
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function delete($id)
    {
        $instance = $this->repository->findOrFail($id);
        if ($instance->markAsDeleted()) {
            return $this->jsonResponseSuccess(null);
        }
        return $this->jsonResponseError();
    }

    /**
     * Xoá tất cả thông báo.
     *
     * ? API này dùng để xoá tất cả thông báo
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function deleteAll()
    {
        $notifications = $this->repository->getQueryBuilder()
            ->where('customer_id', auth('customer')->user()->id)
            ->get();

        foreach ($notifications as $notification) {
            $this->repository->delete($notification->id);
        }
        return $this->jsonResponseSuccess(null);
    }

    public function getNotificationFake(): JsonResponse
    {
        $notifications = $this->repository->getQueryBuilder()
            ->where('customer_id', null)
            ->where('admin_id', null)
            ->paginate(request('limit', 10), ['*'], 'page', request('page', 1));
        return $this->jsonResponseSuccess(new NotificationResource($notifications));
    }
}
