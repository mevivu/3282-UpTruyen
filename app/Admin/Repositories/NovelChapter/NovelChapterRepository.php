<?php

namespace App\Admin\Repositories\NovelChapter;
use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\NovelChapter\NovelChapterRepositoryInterface;
use App\Models\NovelChapter;

class NovelChapterRepository extends EloquentRepository implements NovelChapterRepositoryInterface
{

    protected $select = [];

    public function getModel(){
        return NovelChapter::class;
    }
    public function findOrFailWithRelations($id, array $relations = []){
        $this->findOrFail($id);
        $this->instance = $this->instance->load($relations);
        return $this->instance;
    }
    
    public function attachCategories(NovelChapter $novel, array $categoriesId){
        return $novel->categories()->attach($categoriesId);
    }

    public function syncCategories(NovelChapter $novel, array $categoriesId){
        return $novel->categories()->sync($categoriesId);
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC'){
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }
}