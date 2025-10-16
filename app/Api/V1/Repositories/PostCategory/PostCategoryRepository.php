<?php

namespace App\Api\V1\Repositories\PostCategory;

use App\Admin\Repositories\PostCategory\PostCategoryRepository as AdminPostCategoryRepository;
use App\Api\V1\Repositories\PostCategory\PostCategoryRepositoryInterface;

class PostCategoryRepository extends AdminPostCategoryRepository implements PostCategoryRepositoryInterface
{
    public function paginate($filter)
    {
        $this->getQueryBuilder();

        if (!empty($filter['name'])) {
            $this->instance = $this->instance->where('name', 'like', "%{$filter['name']}%");
        }

        $limit = $filter['limit'] ?? 15; // Mặc định phân trang 15 bản ghi
        return $this->instance->paginate($limit);
    }


    public function getTree()
    {
        $this->instance = $this->model->published()
            ->orderBy('position', 'ASC')
            ->get()
            ->toTree();

        return $this->instance;
    }


    public function findByIdWithAncestorsAndDescendants($id)
    {
        $this->findOrFail($id);

        $this->instance = $this->instance->load([
            'ancestors' => function ($query) {
                $query->defaultOrder();
            },
            'descendants'
        ]);
        return $this->instance;
    }
}
