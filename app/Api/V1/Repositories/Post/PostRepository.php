<?php

namespace App\Api\V1\Repositories\Post;

use App\Admin\Repositories\Post\PostRepository as AdminPostRepository;
use App\Api\V1\Repositories\Post\PostRepositoryInterface;

class PostRepository extends AdminPostRepository implements PostRepositoryInterface
{
    public function getByCategoriesIdsPaginate(array $categoriesIds, $page = 1, $limit = 4)
    {
        $page = $page ? $page - 1 : 0;
        $this->instance = $this->model->published()
            ->hasCategories($categoriesIds)
            ->offset($page * $limit)
            ->limit($limit)
            ->orderBy('id', 'desc')
            ->get();
        return $this->instance;
    }

    public function paginate($filter)
    {
        $this->getQueryBuilder()->published();

        if (!empty($filter['category'])) {
            $this->instance = $this->instance->whereHas('categories', function ($query) use ($filter) {
                $query->where('id', $filter['category']);
            });
        }

        if (!empty($filter['title'])) {
            $this->instance = $this->instance->where('title', 'like', "%{$filter['title']}%");
        }

        if (!empty($filter['excerpt'])) {
            $this->instance = $this->instance->where('excerpt', 'like', "%{$filter['excerpt']}%");
        }

        if (!empty($filter['content'])) {
            $this->instance = $this->instance->where('content', 'like', "%{$filter['content']}%");
        }

        $limit = $filter['limit'] ?? 15; // Mặc định phân trang 15 bản ghi
        return $this->instance->paginate($limit);
    }


    public function findByPublished($id)
    {
        $this->instance = $this->model->where('id', $id)
            ->published()
            ->firstOrFail();

        return $this->instance;
    }

    public function getFeaturedPaginate($filter)
    {
        $this->getQueryBuilder()->published()->featured();

        if (!empty($filter['category'])) {
            $this->instance = $this->instance->whereHas('categories', function ($query) use ($filter) {
                $query->where('id', $filter['category']);
            });
        }

        if (!empty($filter['title'])) {
            $this->instance = $this->instance->where('title', 'like', "%{$filter['title']}%");
        }

        if (!empty($filter['excerpt'])) {
            $this->instance = $this->instance->where('excerpt', 'like', "%{$filter['excerpt']}%");
        }

        if (!empty($filter['content'])) {
            $this->instance = $this->instance->where('content', 'like', "%{$filter['content']}%");
        }

        $limit = $filter['limit'] ?? 15; // Mặc định phân trang 15 bản ghi
        return $this->instance->paginate($limit);
    }

    public function getPromotionPost($businessID)
    {
        $limit = request()->input('limit', 4);
        $page = request()->input('page', 1);

        $query = $this->model->published();

        $this->instance = $query
            ->where('is_promotion', 1)
            ->latest()
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        return $this->instance;
    }

    public function getAllByBusiness($businessID)
    {
        $limit = request()->input('limit', 10);
        $page = request()->input('page', 1);

        $query = $this->model->published();

        if ($businessID) {
            $query->where('business_id', $businessID)->where('is_admin', 0);
        } else {
            $query->where('is_admin', 1);
        }

        $this->instance = $query
            ->where('is_promotion', 0)
            ->latest()
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        return $this->instance;
    }

    public function getRelated($id, $page = 1, $limit = 10)
    {
        $this->findByPublished($id);

        $this->instance = $this->instance->load(['categories:id']);
        $page = $page ? $page - 1 : 0;
        $categoriesId = $this->instance->categories->pluck('id')->all();
        $this->instance = $this->model->published()
            ->whereNotIn('id', [$id])
            ->hasCategories($categoriesId)
            ->offset($page * $limit)
            ->limit($limit)
            ->orderBy('id', 'desc')
            ->get();

        return $this->instance;
    }
}
