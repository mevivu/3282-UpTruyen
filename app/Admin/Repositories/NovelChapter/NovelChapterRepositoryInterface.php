<?php

namespace App\Admin\Repositories\NovelChapter;
use App\Admin\Repositories\EloquentRepositoryInterface;
use App\Models\NovelChapter;

interface NovelChapterRepositoryInterface extends EloquentRepositoryInterface
{
    public function findOrFailWithRelations($id, array $relations = ['categories']);
    public function attachCategories(NovelChapter $novel, array $categoriesId);
    public function syncCategories(NovelChapter $novel, array $categoriesId);
	public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC');
}