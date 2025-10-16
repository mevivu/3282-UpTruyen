<?php

namespace App\Api\V1\Services\Review;

use App\Api\V1\Services\Review\ReviewServiceInterface;
use  App\Api\V1\Repositories\Review\ReviewRepositoryInterface;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ReviewService implements ReviewServiceInterface
{

    protected $data;

    protected $repository;

    public function __construct(ReviewRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $serviceRequest = ServiceRequest::find($this->data['service_request_id']);
        $this->data['type'] = $serviceRequest->type;
        $this->data['customer_id'] = auth('customer')->id();
        $instance = $this->repository->create($this->data);

        $serviceRequest->update(['is_reviewed' => 1]);
        return $instance;
    }
}
