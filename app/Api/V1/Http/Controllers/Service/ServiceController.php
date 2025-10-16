<?php

namespace App\Api\V1\Http\Controllers\Service;

use App\Admin\Http\Controllers\Controller;
use App\Api\V1\Http\Resources\Service\ServiceResource;
use App\Api\V1\Repositories\Service\ServiceRepositoryInterface;
use Illuminate\Http\Request;

/**
 * @group Xe
 */
class ServiceController extends Controller
{

    public function __construct(
        protected ServiceRepositoryInterface $serviceRepository
    ) {}

    public function index(Request $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->serviceRepository->getServices($request);
            },
            function ($vehicles) {
                return ServiceResource::collection($vehicles);
            },
        );
    }
}
