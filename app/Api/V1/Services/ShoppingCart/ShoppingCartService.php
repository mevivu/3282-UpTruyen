<?php

namespace App\Api\V1\Services\ShoppingCart;

use App\Admin\Traits\AuthService;
use App\Admin\Traits\Setup;
use App\Api\V1\Services\ShoppingCart\ShoppingCartServiceInterface;
use App\Api\V1\Repositories\ShoppingCart\ShoppingCartRepositoryInterface;
use App\Traits\UseLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShoppingCartService implements ShoppingCartServiceInterface
{
    use UseLog, AuthService, Setup;
    protected $data;

    protected $repository;
    protected $orderService;

    public function __construct(
        ShoppingCartRepositoryInterface $repository,
    ) {
        $this->repository = $repository;
    }
    public function store(Request $request)
    {
        $this->data = $request->validated();

        try {
            DB::beginTransaction();

            $normalizedOptions = $this->normalizeOptions($this->data['options'] ?? []);

            $compare = [
                'customer_id' => auth()->id(),
                'food_id' => $this->data['food_id'],
                'options' => json_encode($normalizedOptions),
            ];

            $existingCartItem = $this->repository->getBy($compare)->first();

            if ($existingCartItem) {
                $this->repository->updateOrCreate($compare, [
                    'qty' => $existingCartItem->qty + $this->data['qty'],
                ]);
            } else {
                $this->repository->updateOrCreate($compare, [
                    'qty' => $this->data['qty'],
                    'note' => $this->data['note'] ?? null,
                    'food_id' => $this->data['food_id'],
                    'customer_id' => auth()->id(),
                    'options' => json_encode($normalizedOptions),
                ]);
            }

            DB::commit();
            return true;
        } catch (Exception $e) {
            $this->logError('Failed to process store shopping cart: ', $e);
            DB::rollBack();
            return false;
        }
    }

    protected function normalizeOptions(array $rawOptions): array
    {
        $result = [];

        foreach ($rawOptions as $categoryId => $optionIds) {
            $formattedOptions = [];

            foreach ($optionIds as $optionId) {
                $formattedOptions[] = ['option_id' => (string)$optionId];
            }

            $result[] = [
                'category_id' => (int)$categoryId,
                'options' => $formattedOptions,
            ];
        }

        // Sắp xếp để đảm bảo tính nhất quán
        usort($result, fn($a, $b) => $a['category_id'] <=> $b['category_id']);

        return $result;
    }


    public function update(Request $request)
    {
        $this->data = $request->validated();
        try {
            DB::beginTransaction();
            $this->repository->updateMultiple($this->data['id'], $this->data['qty'], $this->data['note'] ?? null, $this->data['options'] ?? null);
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            $this->logError('Failed to process update shopping cart: ', $e);
            return false;
        }
    }

    public function deleteMultiple(Request $request)
    {
        try {
            DB::beginTransaction();
            $this->repository->deleteMultiple($request->input('id'));
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            $this->logError('Failed to process delete shopping cart: ', $e);
            return false;
        }
    }
}
