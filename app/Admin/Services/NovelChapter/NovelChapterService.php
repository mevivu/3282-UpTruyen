<?php

namespace App\Admin\Services\NovelChapter;

use App\Admin\Services\NovelChapter\NovelChapterServiceInterface;
use App\Admin\Repositories\NovelChapter\NovelChapterRepositoryInterface;
use App\Admin\Repositories\NovelCategory\NovelCategoryRepositoryInterface;
use App\Enums\FeaturedStatus;
use App\Enums\NovelChapter\NovelChapterType;
use App\Enums\PriorityStatus;
use App\Traits\UseLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;
use Illuminate\Support\Str;

class NovelChapterService implements NovelChapterServiceInterface
{
    use UseLog;


    protected array $data;

    protected NovelChapterRepositoryInterface $repository;

    public function __construct(
        NovelChapterRepositoryInterface $repository,
    ) {
        $this->repository = $repository;
    }

    public function store(Request $request)
    {
        $this->data = $request->validated();
        $this->data['novels_id'] = $this->data['novels_id'];
        $this->data['novel_type'] = NovelChapterType::Default;
        $this->data['posted_at'] = now();
        if ($this->data['is_featured'] == 0) {
            $this->data['is_featured'] = FeaturedStatus::Featureless;
        }
        DB::beginTransaction();
        try {
            $novel = $this->repository->create($this->data);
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
        DB::beginTransaction();
        try {
            $novel = $this->repository->update($this->data['id'], $this->data);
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
