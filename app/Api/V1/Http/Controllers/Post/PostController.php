<?php

namespace App\Api\V1\Http\Controllers\Post;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Repositories\PostCategory\PostCategoryRepositoryInterface;
use App\Api\V1\Http\Requests\Home\HomeRequest;
use App\Api\V1\Http\Requests\Post\PostRelatedRequest;
use App\Api\V1\Http\Requests\Post\PostRequest;
use App\Api\V1\Http\Resources\Post\{AllPostResource, ShowPostResource};
use App\Api\V1\Repositories\Post\PostRepositoryInterface;

/**
 * @group Bài viết
 */

class PostController extends Controller
{
    protected $postCategoryRepository;
    public function __construct(
        PostRepositoryInterface $repository,
        PostCategoryRepositoryInterface $postCategoryRepository,
    ) {
        $this->repository = $repository;
        $this->postCategoryRepository = $postCategoryRepository;
    }
    /**
     * DS bài viết
     *
     * ? Lấy danh sách bài viết.
     *
     * @queryParam category integer required
     * ID Chuyên mục. Example: 1
     *
     * @queryParam page integer
     * Trang hiện tại, page > 0. Example: 1
     *
     * @queryParam limit integer
     * Số lượng bài viết trong 1 trang. limit > 0. Example: 1
     *
     * @queryParam title string
     * Tiêu đề bài viết. Example: tiêu đề
     *
     * @queryParam excerpt string
     * Mô tả ngắn bài viết. Example: mô tả ngắn
     *
     * @queryParam content string
     * Nội dung bài viết. Example: nội dung
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Post/AllPostResourceWithCategoryName.json
     */
    public function index(PostRequest $request)
    {
        $data = $request->validated();

        $posts = $this->repository->paginate($data);
        $posts = new AllPostResource($posts);

        if (isset($data['category'])) {
            $category = $this->postCategoryRepository->find($data['category']);
            if ($category) {
                return response()->json([
                    'status' => 200,
                    'message' => __('success'),
                    'category_name' => $category->name,
                    'data' => $posts
                ]);
            }
        }

        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'category_name' => null,
            'data' => $posts
        ]);
    }
    /**
     * DS bài viết nổi bật
     *
     * ? Lấy danh sách bài viết nổi bật.
     *
     * @queryParam category integer required
     * ID Chuyên mục. Example: 1
     *
     * @queryParam page integer
     * Trang hiện tại, page > 0. Example: 1
     *
     * @queryParam limit integer
     * Số lượng bài viết trong 1 trang, limit > 0. Example: 1
     *
     * @queryParam title string
     * Tiêu đề bài viết. Example: tiêu đề
     *
     * @queryParam excerpt string
     * Mô tả ngắn bài viết. Example: mô tả ngắn
     *
     * @queryParam content string
     * Nội dung bài viết. Example: nội dung
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Post/AllPostResource.json
     */
    public function featured(PostRequest $request)
    {
        $data = $request->validated();

        $posts = $this->repository->getFeaturedPaginate($data);
        $posts = new AllPostResource($posts);

        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => $posts
        ]);
    }
    /**
     * Chi tiết bài viết
     *
     * ? Lấy chi tiết bài viết.
     *
     * @pathParam id integer required
     * id bài viết. Example: 1
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Post/ShowPostResource.json
     */
    public function show($id)
    {
        $post = $this->repository->findByPublished($id);
        $post = new ShowPostResource($post);
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => $post
        ]);
    }
    /**
     * DS bài viết liên quan
     *
     * ? Lấy danh sách bài viết liên quan.
     *
     * @pathParam id integer required
     * id bài viết. Example: 1
     *
     * @queryParam page integer
     * Trang hiện tại, page > 0. Example: 1
     *
     * @queryParam title string
     * Tiêu đề bài viết. Example: tiêu đề
     *
     * @queryParam excerpt string
     * Mô tả ngắn bài viết. Example: mô tả ngắn
     *
     * @queryParam content string
     * Nội dung bài viết. Example: nội dung
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Post/AllPostResource.json
     */
    public function related($id, PostRelatedRequest $request)
    {
        $posts = $this->repository->getRelated($id, $request->validated());
        $posts = new AllPostResource($posts);

        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => $posts
        ]);
    }
}
