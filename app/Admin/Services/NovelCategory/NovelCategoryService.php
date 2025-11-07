<?php

namespace App\Admin\Services\NovelCategory;

use App\Admin\Services\NovelCategory\NovelCategoryServiceInterface;
use App\Admin\Repositories\NovelCategory\NovelCategoryRepositoryInterface;
use App\Admin\Repositories\Novel\NovelRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NovelCategoryService implements NovelCategoryServiceInterface
{

    protected array $data;

    protected NovelCategoryRepositoryInterface $repository;
    protected NovelRepositoryInterface $novelRepository;

    public function __construct(
        NovelCategoryRepositoryInterface $repository,
        NovelRepositoryInterface $novelRepository
    ) {
        $this->repository = $repository;
        $this->novelRepository = $novelRepository;
    }

    public function store(Request $request)
    {

        $this->data = $request->validated();
        $slug = Str::slug($this->data['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (
            $this->repository->getQueryBuilder()->where('slug', $slug)->exists()
            ||
            $this->novelRepository->getQueryBuilder()->where('slug', $slug)->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        $this->data['slug'] = $slug;
        
        return $this->repository->create($this->data);
    }


    public function update(Request $request): object|bool
    {
        $this->data = $request->validated();
        if (isset($this->data['is_admin']) && $this->data['is_admin']) {
            unset($this->data['business_id']);
        }
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $this->data['slug'])) {
            return false;
        }
        if (
            $this->repository->getQueryBuilder()->where('slug', $this->data['slug'])->where('id', '!=', $this->data['id'])->exists()
            ||
            $this->novelRepository->getQueryBuilder()->where('slug', $this->data['slug'])->exists()
        ) {
            return false;
        }
        return $this->repository->update($this->data['id'], $this->data);
    }

    public function delete($id): object|bool
    {
        return $this->repository->delete($id);
    }
}
