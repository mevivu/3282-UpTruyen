<?php

namespace App\Api\V1\Http\Controllers\Slider;

use App\Admin\Http\Controllers\Controller;
use App\Api\V1\Repositories\Slider\SliderRepositoryInterface;
use App\Api\V1\Http\Requests\Slider\SliderRequest;
use App\Api\V1\Http\Resources\Slider\SliderResource;

/**
 * @group Slider
 */

class SliderController extends Controller
{

    public function __construct(
        SliderRepositoryInterface $repository
    ) {
        $this->repository = $repository;
    }
    /**
     * Chi tiết slider
     *
     * ? Lấy chi tiết slider.
     *
     * @responseFile 200 App/Api/V1/Http/Slider/ShowSliderResource.json
     */
    public function show($key)
    {

        $slider = $this->repository->findByPlainKeyWithRelations($key);
        $slider = new SliderResource($slider);
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => $slider
        ]);
    }
}
