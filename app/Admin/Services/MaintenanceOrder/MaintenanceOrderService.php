<?php

namespace App\Admin\Services\MaintenanceOrder;

use App\Admin\Repositories\Material\MaterialRepositoryInterface;
use App\Admin\Repositories\MaintenanceOrder\MaintenanceOrderRepositoryInterface;
use App\Admin\Repositories\MaintenanceOrderItem\MaintenanceOrderItemRepositoryInterface;
use App\Admin\Traits\Setup;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaintenanceOrderService implements MaintenanceOrderServiceInterface
{
    use Setup;

    protected $data;
    protected $orderRepository;
    protected $itemRepository;
    protected $materialRepository;

    public function __construct(
        MaintenanceOrderRepositoryInterface $orderRepository,
        MaintenanceOrderItemRepositoryInterface $itemRepository,
        MaterialRepositoryInterface $materialRepository,
    ) {
        $this->orderRepository = $orderRepository;
        $this->itemRepository = $itemRepository;
        $this->materialRepository = $materialRepository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();

        $this->data['total_amount'] = $this->data['total_material_amount'] + ($this->data['total_labor_amount']);

        $this->data['service_id'] = json_encode($this->data['service_id']);

        $order = $this->orderRepository->create($this->data);

        if (isset($this->data['materials']['id'])) {
            foreach ($this->data['materials']['id'] as $id) {
                $material = Material::find($id);
                $requestedQuantity = $this->data['materials']['quantity'][$id];

                if ($material->stock < $requestedQuantity || $requestedQuantity <= 0) {
                    // Trừ tổng tiền và tổng vật tư
                    $materialAmount = $requestedQuantity * $this->data['materials']['unit_price'][$id];
                    $this->data['total_material_amount'] -= $materialAmount;
                    $this->data['total_amount'] -= $materialAmount;

                    // Cập nhật lại order với số tiền mới
                    $order->update([
                        'total_material_amount' => $this->data['total_material_amount'],
                        'total_amount' => $this->data['total_amount']
                    ]);

                    continue;
                }

                $this->itemRepository->create([
                    'order_id' => $order->id,
                    'material_id' => $id,
                    'quantity' => $requestedQuantity,
                    'unit_price' => $this->data['materials']['unit_price'][$id],
                    'total_price' => $requestedQuantity * $this->data['materials']['unit_price'][$id],
                ]);
            }
        }

        if ($order->service_request_id) {
            $order->service_request->update(['status' => 'approved']);
        }

        return $order;
    }

    public function update(Request $request)
    {
        $this->data = $request->validated();
        $order = $this->orderRepository->findOrFail($this->data['id']);
        $this->data['total_amount'] = $this->data['total_material_amount'] + ($this->data['total_labor_amount']);

        $order->update($this->data);

        return $order;
    }


    public function delete($id)
    {
        return $this->orderRepository->delete($id);
    }
}
