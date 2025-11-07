<?php

namespace App\Admin\Services\Novel;

use App\Admin\Services\Novel\NovelServiceInterface;
use App\Admin\Repositories\Novel\NovelRepositoryInterface;
use App\Admin\Repositories\NovelCategory\NovelCategoryRepositoryInterface;
use App\Enums\FeaturedStatus;
use App\Enums\Novel\NovelType;
use App\Enums\PriorityStatus;
use App\Traits\UseLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use Illuminate\Support\Str;

class NovelService implements NovelServiceInterface
{
    use UseLog;


    protected array $data;

    protected NovelRepositoryInterface $repository;
    protected NovelCategoryRepositoryInterface $novelCategoryRepository;

    public function __construct(
        NovelRepositoryInterface $repository,
        NovelCategoryRepositoryInterface $novelCategoryRepository
    ) {
        $this->repository = $repository;
        $this->novelCategoryRepository = $novelCategoryRepository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $this->data['meta_title'] = $this->data['title'];
        $this->data['novel_type'] = NovelType::Default;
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
            $novel = $this->repository->create($this->data);
            if (isset($this->data['is_admin']) && $this->data['is_admin']) {
                $this->repository->attachCategories($novel, $adminCategoriesId);
            } else {
                $this->repository->attachCategories($novel, $categoriesId);
            }
            DB::commit();
            return $novel;
        } catch (Throwable $e) {
            DB::rollBack();
            $this->logError('Failed to process create novel CMS', $e);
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
            $novel = $this->repository->update($this->data['id'], $this->data);

            if (isset($this->data['is_admin']) && $this->data['is_admin']) {
                $this->repository->syncCategories($novel, $adminCategoriesId);
            } else {
                $this->repository->syncCategories($novel, $categoriesId);
            }
            DB::commit();
            return $novel;
        } catch (Throwable $e) {
            DB::rollBack();
            $this->logError('Failed to process update novel CMS', $e);
            return false;
        }
    }



    public function delete($id): object|bool
    {
        return $this->repository->delete($id);
    }
}
