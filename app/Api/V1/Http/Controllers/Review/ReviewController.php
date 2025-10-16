<?php

namespace App\Api\V1\Http\Controllers\Review;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Traits\AuthService;
use App\Api\V1\Http\Requests\Review\ReviewRequest;
use App\Api\V1\Repositories\Review\ReviewRepositoryInterface;
use App\Api\V1\Services\Review\ReviewServiceInterface;

/**
 * @group Đánh giá
 */

class ReviewController extends Controller
{
    use AuthService;
    public function __construct(
        ReviewRepositoryInterface $repository,
        ReviewServiceInterface $service
    ) {
        $this->repository = $repository;
        $this->service = $service;
    }

    /**
     * Tạo đánh giá
     *
     * ? Tạo đánh giá.
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @bodyParam service_request_id integer required
     * id yêu cầu dịch vụ. Example: 20
     *
     * @bodyParam rating integer required
     * Số sao đánh giá. Example: 5
     *
     * @bodyParam content string
     * Nội dung đánh giá. Example: content
     *
     * @responseFile 200 BaseResource.json
     */
    public function store(ReviewRequest $request)
    {
        $response = $this->service->store($request);
        if ($response) {
            return response()->json([
                'status' => 200,
                'message' => __('success'),
            ], 200);
        }
        return response()->json([
            'status' => 500,
            'message' => __('fail'),
        ], 500);
    }
}
