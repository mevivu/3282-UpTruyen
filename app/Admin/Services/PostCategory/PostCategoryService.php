<?php

namespace App\Admin\Services\PostCategory;

use App\Admin\Services\PostCategory\PostCategoryServiceInterface;
use App\Admin\Repositories\PostCategory\PostCategoryRepositoryInterface;
use App\Admin\Repositories\Post\PostRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostCategoryService implements PostCategoryServiceInterface
{

    protected array $data;

    protected PostCategoryRepositoryInterface $repository;
    protected PostRepositoryInterface $postRepository;

    public function __construct(
        PostCategoryRepositoryInterface $repository,
        PostRepositoryInterface $postRepository
    ) {
        $this->repository = $repository;
        $this->postRepository = $postRepository;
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
            $this->postRepository->getQueryBuilder()->where('slug', $slug)->exists()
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
            $this->postRepository->getQueryBuilder()->where('slug', $this->data['slug'])->exists()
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
