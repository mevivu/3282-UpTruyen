<?php

namespace App\Api\V1\Http\Controllers\PostCategory;

use App\Admin\Http\Controllers\Controller;
use App\Api\V1\Http\Requests\PostCategory\PostCategoryRequest;
use App\Api\V1\Http\Resources\PostCategory\AllPostCategoryTreeResource;
use App\Api\V1\Http\Resources\PostCategory\ShowCategoryWithPostResource;
use App\Api\V1\Repositories\PostCategory\PostCategoryRepositoryInterface;
use App\Api\V1\Repositories\Post\PostRepositoryInterface;

/**
 * @group Chuyên mục
 */

class PostCategoryController extends Controller
{
    protected $repositoryProduct;
    protected $repositoryPost;
    public function __construct(
        PostCategoryRepositoryInterface $repository,
        PostRepositoryInterface $repositoryPost
    ) {
        $this->repository = $repository;
        $this->repositoryPost = $repositoryPost;
    }

    /**
     * Danh sách danh mục bài viết
     *
     * ? Lấy danh sách danh mục bài viết.
     *
     * @queryParam limit integer
     * Số lượng bài viết muốn lấy mỗi chuyên mục. Example: 4
     *
     * @queryParam page integer
     * Số trang. Example: 4
     *
     * @queryParam name string
     * Tên chuyên mục. Example: 4
     *
     * @responseFile 200 App/Api/V1/Http/Resources/PostCategory/AllPostCategoryResource.json
     */
    public function index(PostCategoryRequest $request)
    {
        $data = $request->validated();
        $categories = $this->repository->paginate($data);
        $categories = new AllPostCategoryTreeResource($categories);

        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => $categories
        ]);
    }
    /**
     * Chi tiết chuyên mục
     *
     * ? Lấy chi tiết chuyên mục.
     *
     * @pathParam id integer required
     * id hoặc chuyên mục. Example: 1
     *
     * @queryParam limit integer
     * Số lượng bài viết muốn lấy mỗi chuyên mục. Example: 4
     *
     * @responseFile 200 App/Api/V1/Http/Resources/PostCategory/ShowPostCategoryResource.json
     */
    public function show($id)
    {
        try {
            $category = $this->repository->findByIdWithAncestorsAndDescendants($id);
            $category = new ShowCategoryWithPostResource($category, $this->repositoryPost);

            return response()->json([
                'status' => 200,
                'message' => __('success'),
                'data' => $category
            ]);
        } catch (\Throwable $th) {
            throw $th;
            return response()->json([
                'status' => 404,
                'message' => __('not_found')
            ], 404);
        }
    }
}
