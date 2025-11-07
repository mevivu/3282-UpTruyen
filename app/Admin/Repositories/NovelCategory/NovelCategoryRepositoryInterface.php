<?php

namespace App\Admin\Repositories\NovelCategory;

use App\Admin\Repositories\EloquentRepositoryInterface;

interface NovelCategoryRepositoryInterface extends EloquentRepositoryInterface
{
    public function getFlatTreeNotInNode(array $nodeId);

    public function getFlatTree();

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
    public function getNovelCategoryByBusinessID();
    public function getAdminCategory();
    public function getCategory();
}
