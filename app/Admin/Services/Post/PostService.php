<?php

namespace App\Admin\Services\Post;

use App\Admin\Services\Post\PostServiceInterface;
use App\Admin\Repositories\Post\PostRepositoryInterface;
use App\Admin\Repositories\PostCategory\PostCategoryRepositoryInterface;
use App\Enums\FeaturedStatus;
use App\Enums\Post\PostType;
use App\Enums\PriorityStatus;
use App\Traits\UseLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use Illuminate\Support\Str;

class PostService implements PostServiceInterface
{
    use UseLog;


    protected array $data;

    protected PostRepositoryInterface $repository;
    protected PostCategoryRepositoryInterface $postCategoryRepository;

    public function __construct(
        PostRepositoryInterface $repository,
        PostCategoryRepositoryInterface $postCategoryRepository
    ) {
        $this->repository = $repository;
        $this->postCategoryRepository = $postCategoryRepository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $this->data['meta_title'] = $this->data['title'];
        $this->data['post_type'] = PostType::Default;
        $this->data['posted_at'] = now();
        if ($this->data['is_featured'] == 0) {
            $this->data['is_featured'] = FeaturedStatus::Featureless;
        }
        $categoriesId = $this->data['categories_id'] ?? [];
        unset($this->data['categories_id']);
        $adminCategoriesId = $this->data['admin_categories_id'] ?? [];
        unset($this->data['admin_categories_id']);
        DB::beginTransaction();
        try {
            $post = $this->repository->create($this->data);
            if (isset($this->data['is_admin']) && $this->data['is_admin']) {
                $this->repository->attachCategories($post, $adminCategoriesId);
            } else {
                $this->repository->attachCategories($post, $categoriesId);
            }
            DB::commit();
            return $post;
        } catch (Throwable $e) {
            DB::rollBack();
            $this->logError('Failed to process create post CMS', $e);
            return false;
        }
    }

    public function update(Request $request): object|bool
    {
        $this->data = $request->validated();
        $current = $this->repository->getQueryBuilderOrderBy('id')->where('id', $this->data['id'])->first();
        if ($this->data['is_public'] == 0 && $current->is_public == 1) {
            $this->data['posted_at'] = now();
        }
        $categoriesId = $this->data['categories_id'] ?? [];
        unset($this->data['categories_id']);
        $adminCategoriesId = $this->data['admin_categories_id'] ?? [];
        unset($this->data['admin_categories_id']);
        DB::beginTransaction();
        try {
            $post = $this->repository->update($this->data['id'], $this->data);

            if (isset($this->data['is_admin']) && $this->data['is_admin']) {
                $this->repository->syncCategories($post, $adminCategoriesId);
            } else {
                $this->repository->syncCategories($post, $categoriesId);
            }
            DB::commit();
            return $post;
        } catch (Throwable $e) {
            DB::rollBack();
            $this->logError('Failed to process update post CMS', $e);
            return false;
        }
    }



    public function delete($id): object|bool
    {
        return $this->repository->delete($id);
    }
}
