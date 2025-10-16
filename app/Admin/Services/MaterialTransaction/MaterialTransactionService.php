<?php

namespace App\Admin\Services\MaterialTransaction;

use App\Admin\Repositories\Material\MaterialRepositoryInterface;
use App\Admin\Repositories\MaterialTransaction\MaterialTransactionRepositoryInterface;
use App\Admin\Repositories\MaterialTransactionItem\MaterialTransactionItemRepositoryInterface;
use App\Admin\Traits\Setup;
use App\Enums\DefaultStatus;
use App\Enums\Material\MaterialTransactionType;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MaterialTransactionService implements MaterialTransactionServiceInterface
{
    use Setup;
    protected $data;
    protected $transactionRepository;
    protected $itemRepository;
    protected $materialRepository;

    public function __construct(
        MaterialTransactionRepositoryInterface $transactionRepository,
        MaterialTransactionItemRepositoryInterface $itemRepository,
        MaterialRepositoryInterface $materialRepository
    ) {
        $this->transactionRepository = $transactionRepository;
        $this->itemRepository = $itemRepository;
        $this->materialRepository = $materialRepository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();

        $this->data['created_by'] = auth('admin')->id();

        $this->data['code'] = $this->createCodeMaterialTransaction();

        $transaction = $this->transactionRepository->create($this->data);

        foreach ($this->data['material_transaction_detail']['id'] as $key => $id) {
            $this->itemRepository->create([
                'transaction_id' => $transaction->id,
                'material_id' => $this->data['material_transaction_detail']['material_id'][$key],
                'quantity' => $this->data['material_transaction_detail']['quantity'][$key],
                'unit_price' => $this->data['material_transaction_detail']['unit_price'][$key] ?? 0,
                'total_price' => $this->data['material_transaction_detail']['total_price'][$key] * $this->data['material_transaction_detail']['quantity'][$key],
            ]);
        }

        return $transaction;
    }

    public function update(Request $request)
    {
        $this->data = $request->validated();

        $transaction = $this->transactionRepository->findOrFail($this->data['id']);

        // If not super admin and trying to update status, abort
        if (!isSuperAdmin() && isset($this->data['status'])) {
            abort(403);
        }

        // If already approved, only update note
        if ($transaction->status === DefaultStatus::Approved->value) {
            $this->transactionRepository->update($transaction->id, [
                'note' => $this->data['note'] ?? null
            ]);
            return $transaction;
        }

        $oldStatus = $transaction->status;
        $newStatus = $this->data['status'] ?? $oldStatus;
        $effectiveType = $transaction->type;
        $isApproving = $oldStatus === DefaultStatus::Pending->value && $newStatus === DefaultStatus::Approved->value;


        // If approving and is export, ensure enough stock first
        if ($isApproving && $effectiveType === MaterialTransactionType::Export->value) {
            $this->assertEnoughStockForExport($this->data['material_transaction_detail']);
        }

        // Delete old items and recreate (no stock change yet)
        $transaction->items()->delete();

        // Update header
        $this->transactionRepository->update($transaction->id, $this->data);

        foreach ($this->data['material_transaction_detail']['id'] as $key => $id) {
            $this->itemRepository->create([
                'transaction_id' => $transaction->id,
                'material_id' => $this->data['material_transaction_detail']['material_id'][$key],
                'quantity' => $this->data['material_transaction_detail']['quantity'][$key],
                'unit_price' => $this->data['material_transaction_detail']['unit_price'][$key] ?? 0,
                'total_price' => $this->data['material_transaction_detail']['total_price'][$key] * $this->data['material_transaction_detail']['quantity'][$key],
            ]);

            // Apply stock only when transitioning pending -> approved
            if ($isApproving) {
                $this->applyStockChange($this->data['material_transaction_detail']['material_id'][$key], $this->data['material_transaction_detail']['quantity'][$key], $effectiveType);
            }
        }

        return $transaction;
    }

    public function delete($id)
    {
        return $this->transactionRepository->delete($id);
    }

    protected function assertEnoughStockForExport(array $items): void
    {
        $materialIds = $items['material_id'] ?? [];
        $quantities = $items['quantity'] ?? [];

        if (empty($materialIds) || empty($quantities)) {
            return;
        }

        $materials = Material::query()->whereIn('id', $materialIds)->get()->keyBy('id');

        foreach ($materialIds as $index => $materialId) {
            $quantity = $quantities[$index] ?? 0;
            $material = $materials[$materialId] ?? null;

            if (!$material) {
                continue;
            }

            if ((int)$material->stock < (int)$quantity) {
                throw ValidationException::withMessages([
                    'items' => [__('not_enough_stock_for_material') . ' ' . $material->name],
                ]);
            }
        }
    }

    protected function applyStockChange(int $materialId, int $quantity, string $type): void
    {
        $material = Material::find($materialId);
        if (!$material) {
            return;
        }
        if ($type === MaterialTransactionType::Import->value) {
            $material->stock = (int)$material->stock + $quantity;
        } else {
            $material->stock = (int)$material->stock - $quantity;
        }
        $material->save();
    }

    protected function reverseType(string $type): string
    {
        return $type === MaterialTransactionType::Import->value
            ? MaterialTransactionType::Export->value
            : MaterialTransactionType::Import->value;
    }
}
