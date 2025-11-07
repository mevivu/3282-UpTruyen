<?php

namespace App\Admin\Repositories\Novel;
use App\Admin\Repositories\EloquentRepository;
use App\Admin\Repositories\Novel\NovelRepositoryInterface;
use App\Models\Novel;

class NovelRepository extends EloquentRepository implements NovelRepositoryInterface
{

    protected $select = [];

    public function getModel(){
        return Novel::class;
    }
    public function findOrFailWithRelations($id, array $relations = ['categories']){
        $this->findOrFail($id);
        $this->instance = $this->instance->load($relations);
        return $this->instance;
    }
    
    public function attachCategories(Novel $novel, array $categoriesId){
        return $novel->categories()->attach($categoriesId);
    }

    public function syncCategories(Novel $novel, array $categoriesId){
        return $novel->categories()->sync($categoriesId);
    }

    public function getQueryBuilderOrderBy($column = 'id', $sort = 'DESC'){
        $this->getQueryBuilder();
        $this->instance = $this->instance->orderBy($column, $sort);
        return $this->instance;
    }
}