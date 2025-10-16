<?php

namespace App\Api\V1\Services\ServiceRequest;

use App\Api\V1\Services\ServiceRequest\ServiceRequestServiceInterface;
use  App\Api\V1\Repositories\ServiceRequest\ServiceRequestRepositoryInterface;
use Illuminate\Http\Request;
use App\Admin\Services\File\FileService;
use App\Enums\Service\ServiceType;
use App\Enums\ServiceRequest\ServiceRequestStatus;

class ServiceRequestService implements ServiceRequestServiceInterface
{

    protected $data;

    protected $repository;
    protected $fileService;

    public function __construct(ServiceRequestRepositoryInterface $repository, FileService $fileService)
    {
        $this->repository = $repository;
        $this->fileService = $fileService;
    }

    public function storeWarranty(Request $request)
    {
        $this->data = $request->validated();
        $this->data['customer_id'] = auth('customer')->user()->id;
        $this->data['status'] = ServiceRequestStatus::Pending->value;
        $this->data['type'] = ServiceType::Warranty->value;
        if (isset($this->data['images'])) {
            $images = [];
            foreach ($this->data['images'] as $image) {
                $images[] = $this->fileService->uploadBase64File('images', $image, null);
            }
            $this->data['images'] = $images;
        }
        $instance = $this->repository->create($this->data);
        return $instance;
    }

    public function storeRepair(Request $request)
    {
        $this->data = $request->validated();
        $this->data['customer_id'] = auth('customer')->user()->id;
        $this->data['status'] = ServiceRequestStatus::Pending->value;
        $this->data['type'] = ServiceType::Repair->value;
        $this->data['service_id'] = json_encode($this->data['service_id']);
        if (isset($this->data['images'])) {
            $images = [];
            foreach ($this->data['images'] as $image) {
                $images[] = $this->fileService->uploadBase64File('images', $image, null);
            }
            $this->data['images'] = $images;
        }
        $instance = $this->repository->create($this->data);
        return $instance;
    }

    public function storeMaintenance(Request $request)
    {
        $this->data = $request->validated();
        $this->data['customer_id'] = auth('customer')->user()->id;
        $this->data['status'] = ServiceRequestStatus::Pending->value;
        $this->data['type'] = ServiceType::Maintenance->value;
        $this->data['service_id'] = json_encode($this->data['service_id']);
        if (isset($this->data['images'])) {
            $images = [];
            foreach ($this->data['images'] as $image) {
                $images[] = $this->fileService->uploadBase64File('images', $image, null);
            }
            $this->data['images'] = $images;
        }
        $instance = $this->repository->create($this->data);
        return $instance;
    }

    public function cancel($id)
    {
        return $this->repository->update($id, ['status' => ServiceRequestStatus::Rejected->value]);
    }
}
