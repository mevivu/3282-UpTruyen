<?php

namespace App\Admin\Repositories\NovelCategory;

use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\NovelCategory\NovelCategoryRepositoryInterface;
use App\Models\NovelCategory;

class NovelCategoryRepository extends EloquentRepository implements NovelCategoryRepositoryInterface
{

    protected $select = [];

    public function getModel()
    {
        return NovelCategory::class;
    }
    public function getFlatTreeNotInNode(array $nodeId)
    {
        $this->getQueryBuilderOrderBy('position', 'ASC');
        $this->instance = $this->instance->whereNotIn('id', $nodeId)
            ->withDepth()
            ->get()
            ->toFlatTree();
        return $this->instance;
    }
    public function getFlatTree()
    {
        $this->getQueryBuilderOrderBy('position', 'ASC');
        $this->instance = $this->instance->withDepth()
            ->get()
            ->toFlatTree();
        return $this->instance;
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC')
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }

    public function getNovelCategoryByBusinessID()
    {
        $this->getQueryBuilder();
        return $this->instance;
    }

    public function getAdminCategory()
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->where('is_admin', 1)->get();
        return $this->instance;
    }

    public function getCategory()
    {
        $this->getQueryBuilder();
        $this->instance = $this->instance->where('is_public', 1)->get();
        return $this->instance;
    }
}
