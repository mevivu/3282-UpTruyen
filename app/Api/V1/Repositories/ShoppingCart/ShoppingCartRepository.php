<?php

namespace App\Api\V1\Repositories\ShoppingCart;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\ShoppingCart\ShoppingCartRepository as AdminShoppingCartRepository;
use App\Api\V1\Repositories\ShoppingCart\ShoppingCartRepositoryInterface;
use App\Models\ShoppingCart;
use Illuminate\Database\Eloquent\Collection;

class ShoppingCartRepository extends EloquentRepository implements ShoppingCartRepositoryInterface
{
    public function getModel()
    {
        return ShoppingCart::class;
    }

    public function findManyById(array $ids): Collection
    {
        return $this->model->whereIn('id', $ids)->get();
    }

    public function getAuthCurrent()
    {
        $this->instance = $this->model->currentAuth()
            ->orderBy('id', 'desc')
            ->get();

        return $this->instance;
    }

    public function updateOrCreate($compare, $data)
    {
        $this->instance = $this->model->updateOrCreate($compare, $data);
        return $this->instance;
    }

    public function updateMultiple(array $ids, array $qty, ?array $note = null, ?array $options = null)
    {
        $arrayDelete = [];
        foreach ($ids as $key => $id) {
            if (isset($qty[$id])) {
                if ($qty[$id] > 0) {
                    $this->model->currentAuth()->where('id', $id)->update([
                        'qty' => $qty[$id],
                    ]);
                } else {
                    $arrayDelete[] = $id;
                }
            }
            if (isset($note[$id])) {
                $this->model->currentAuth()->where('id', $id)->update([
                    'note' => $note[$id],
                ]);
            }
            if (isset($options[$id])) {
                $normalizedOptions = $this->normalizeOptions($options[$id]);
                $this->model->currentAuth()->where('id', $id)->update([
                    'options' => json_encode($normalizedOptions),
                ]);
            }
        }
        $this->deleteMultiple($arrayDelete);
        return true;
    }
    public function deleteAllCurrentAuth()
    {
        return $this->model->currentAuth()->delete();
    }
    public function deleteMultiple(array $ids)
    {
        if (count($ids) > 0) {
            $this->model->currentAuth()->whereIn('id', $ids)->delete();
        }
        return true;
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
}
