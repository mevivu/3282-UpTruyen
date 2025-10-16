<?php

namespace App\Api\V1\Http\Controllers\Home;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Api\V1\Http\Resources\PostCategory\AllPostCategoryTreeResource;
use App\Api\V1\Http\Resources\Slider\SliderResource;
use App\Api\V1\Http\Resources\VehicleType\VehicleTypeResource;
use App\Models\Faq;
use App\Api\V1\Repositories\Post\PostRepository;
use App\Api\V1\Repositories\PostCategory\PostCategoryRepositoryInterface;
use App\Api\V1\Repositories\Slider\SliderRepositoryInterface;
use App\Enums\Setting\SettingGroup;
use App\Models\Setting;

/**
 * @group Trang chủ
 */
class HomeController extends Controller
{
    protected $businessRepository;
    protected $postCategoryRepository;
    protected $postRepository;
    protected $sliderRepository;
    protected $vehicleTypeRepository;
    public function __construct(
        PostCategoryRepositoryInterface $postCategoryRepository,
        PostRepository $postRepository,
        SliderRepositoryInterface $sliderRepository,
        VehicleTypeRepositoryInterface $vehicleTypeRepository,
    ) {
        $this->postCategoryRepository = $postCategoryRepository;
        $this->postRepository = $postRepository;
        $this->sliderRepository = $sliderRepository;
        $this->vehicleTypeRepository = $vehicleTypeRepository;
    }
    /**
     * Lấy thông tin trang chủ
     *
     * ? Lấy thông tin trang chủ
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Home/ShowCustomerHomeResource.json
     */
    public function customerHome()
    {
        $postCategories = new AllPostCategoryTreeResource($this->postCategoryRepository->getTree());
        $faqs = Faq::all();
        $homeSlider = $this->sliderRepository->getQueryBuilder()->where('plain_key', 'home')->first();
        $allSettings = Setting::whereIn('group', [SettingGroup::General])->get();
        $vehicleTypes = $this->vehicleTypeRepository->getQueryBuilder()->select('id', 'name')->get()->load('vehicles');
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => [
                'vehicle_types' => VehicleTypeResource::collection($vehicleTypes),
                'post_categories' => $postCategories,
                'faqs' => $faqs,
                'slider' => $homeSlider ? new SliderResource($homeSlider) : null,
                'about_us' => $allSettings->where('setting_key', 'about_us')->first()?->plain_value,
                'policy' => $allSettings->where('setting_key', 'policy')->first()?->plain_value,
                'address' => $allSettings->where('setting_key', 'address')->first()?->plain_value,
                'show_room_1' => $allSettings->where('setting_key', 'show_room_1')->first()?->plain_value,
                'show_room_2' => $allSettings->where('setting_key', 'show_room_2')->first()?->plain_value,
                'email' => $allSettings->where('setting_key', 'email')->first()?->plain_value,
                'phone' => $allSettings->where('setting_key', 'phone')->first()?->plain_value,
                'fax' => $allSettings->where('setting_key', 'fax')->first()?->plain_value,
                'website' => $allSettings->where('setting_key', 'website')->first()?->plain_value,
            ]
        ]);
    }
}
