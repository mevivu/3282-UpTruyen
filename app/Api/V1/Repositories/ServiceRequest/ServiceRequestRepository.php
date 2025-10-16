<?php

namespace App\Api\V1\Repositories\ServiceRequest;

use App\Admin\Repositories\ServiceRequest\ServiceRequestRepository as AdminServiceRequestRepository;
use App\Api\V1\Repositories\ServiceRequest\ServiceRequestRepositoryInterface;
use Illuminate\Http\Request;

class ServiceRequestRepository extends AdminServiceRequestRepository implements ServiceRequestRepositoryInterface
{
    public function getWithDetails($id)
    {
        $this->instance = $this->model->with([
            'vehicle',
            'customer'
        ])->findOrFail($id);

        return $this->instance;
    }

    public function getMyServiceRequests(Request $request)
    {
        $query = $this->model->where('customer_id', auth('customer')->user()->id);

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $this->instance = $query->with(['vehicle', 'customer'])
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->instance;
    }
}
