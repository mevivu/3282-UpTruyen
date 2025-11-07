<?php

namespace App\Admin\Repositories\Novel;
use App\Admin\Repositories\EloquentRepositoryInterface;
use App\Models\Novel;

interface NovelRepositoryInterface extends EloquentRepositoryInterface
{
    public function findOrFailWithRelations($id, array $relations = ['categories']);
    public function attachCategories(Novel $novel, array $categoriesId);
    public function syncCategories(Novel $novel, array $categoriesId);
	public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
}