<?php

namespace App\Api\V1\Http\Controllers\AdminRestaurant;

use App\Admin\Http\Controllers\Controller;
use App\Api\V1\Http\Requests\AdminRestaurant\{RegisterRequest, LoginRequest, LogoutRequest, PasswordResetUpdateRequest, UpdateRequest, UpdateAdditionalInfoRequest, UpdateMoreInfoRequest, UpdatePasswordRequest};
use App\Api\V1\Repositories\AdminRestaurant\AdminRestaurantRepositoryInterface;
use App\Api\V1\Services\AdminRestaurant\AdminRestaurantServiceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Api\V1\Http\Resources\AdminRestaurant\AdminRestaurantResource;

/**
 * @group User nhà hàng
 */

class AdminRestaurantController extends Controller
{
    private $login;
    public function __construct(
        AdminRestaurantRepositoryInterface $repository,
        AdminRestaurantServiceInterface $service
    ) {
        $this->repository = $repository;
        $this->service = $service;
    }

    /**
     * Kiểm tra số điện thoại
     *
     * ? Kiểm tra xem số điện thoại đã tồn tại trong hệ thống chưa để phục vụ cho việc đăng ký & quên mật khẩu
     *
     * @queryParam phone string required
     * Số điện thoại của bạn. Example: 0901234567
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function checkPhone()
    {
        try {
            // Kiểm tra xem số điện thoại có tồn tại hay không
            $admin = $this->repository->findByField('phone', request()->input('phone'))->first();

            if (!$admin) {
                return response()->json([
                    'status' => 404,
                    'message' => __('phone_not_exists'),
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'message' => __('phone_unique')
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 400,
                'message' => __('fail')
            ], 400);
        }
    }
    /**
     * Cập nhật mật khẩu (Quên mật khẩu)
     *
     * ? Dùng để đổi mật khẩu mới khi đã xác minh số điện thoại thành công.
     *
     * @bodyParam phone string required
     * Số điện thoại Của bạn. Example: example@gmail.com
     *
     * @bodyParam password string required
     * Mật khẩu mới. Example: 1234
     *
     * @bodyParam password_confirmation string required
     * Lặp lại mật khẩu mới. Example: 1234
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function resetPassword(PasswordResetUpdateRequest $request)
    {
        try {
            $admin = $this->repository->findByField('phone', $request->input('phone'));
            $password = bcrypt($request->input('password'));
            $admin->update([
                'password' => $password,
            ]);
            return response()->json([
                'status' => 200,
                'message' => __('success')
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 400,
                'message' => __('fail')
            ], 400);
        }
    }
    /**
     * Tài khoản của tôi
     *
     * ? Lấy thông tin tài khoản của tôi ( sau khi đã đăng nhập )
     *
     * <b>Giới tính nhân viên ( gender )</b>
     * - 0: Chưa xác định
     * - 1: Nam
     * - 2: Nữ
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/AdminRestaurant/ShowAdminRestaurantResource.json
     */
    public function my_account_info(Request $request)
    {
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => new AdminRestaurantResource($request->user())
        ]);
    }
    /**
     * Đăng ký
     *
     * ? Đăng ký Admin nhà hàng mới trên App nhà hàng.
     *
     * @bodyParam username string required
     * Tên đăng nhập. Example: mevivu
     *
     * @bodyParam password string required
     * Mật khẩu. Example: 123456
     *
     * @bodyParam business_id integer
     * ID Doanh nghiệp cần nhập khi ko phải dky . Example: 1
     *
     * @bodyParam email string
     * Email. Example: marispham1509@gmail.com
     *
     * @bodyParam fullname string required
     * Họ và tên. Example: Phạm Minh Mạnh
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function register(RegisterRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->service->register($request);
            },
        );
    }
    /**
     * Đăng nhập
     *
     * ? API này để Đăng nhập tài khoản. <br />
     *
     * <b>Giới ( gender )</b>
     * - 0: Chưa xác định
     * - 1: Nam
     * - 2: Nữ
     *
     * @bodyParam username string required
     * Tên đăng nhập. Example: 0961592551
     *
     * @bodyParam password string required
     * Mật khẩu của bạn. Example: 123456
     *
     * @responseFile 200 App/Api/V1/Http/Resources/AdminRestaurant/AuthAdminRestaurantResource.json
     */
    public function login(LoginRequest $request)
    {
        $this->login = $request->only('username', 'password');
        if (!$token = $this->resolve()) {
            return response()->json([
                'status' => 401,
                'message' =>  __('username_or_password_incorrect')
            ], 401);
        }

        if ($request->has('device_token')) {
            $deviceToken = $request->device_token;
        } else {
            $deviceToken = null;
        }

        return $this->respondWithToken($token, $deviceToken, $request->input('business_id'));
    }
    /**
     * Cập nhật tài khoản
     *
     * ? Cập nhật thông tin tài khoản nhân viên hiện tại. <br />
     * <b>Giới tính nhân viên ( restaurant_gender )</b>
     * - 0: Chưa xác định
     * - 1: Nam
     * - 2: Nữ
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @bodyParam username string Tên đăng nhập của Nhân viên. Example: testadmin123
     * @bodyParam email string Địa chỉ email của Nhân viên. Example: testadmin@example.com
     * @bodyParam fullname string Họ và tên của Nhân viên. Example: Phạm Minh Mạnh
     * @bodyParam address string Địa chỉ của Nhân viên. Example: 123 Đường ABC, Quận 1, TP.HCM
     * @bodyParam phone string Số điện thoại của Nhân viên (hỗ trợ các đầu số hợp lệ). Example: 0901234567
     * @bodyParam birthday date Ngày sinh của Nhân viên (định dạng Y-m-d). Example: 1995-05-15
     * @bodyParam gender string Giới tính của Nhân viên. Example: 1
     * @bodyParam avatar file của hình ảnh đại diện. Example: file base 64
     * @bodyParam description string Mô tả về Nhân viên. Example: Quản lý kho hàng
     * @bodyParam device_token string Token thiết bị của Nhân viên dùng cho thông báo. Example: djsi32hfsjh32rfwe
     * @bodyParam id_card string Số CMND/CCCD của Nhân viên (phải là duy nhất). Example: 123456789012
     * @bodyParam id_card_issued_date date Ngày cấp CMND/CCCD (định dạng Y-m-d). Example: 2020-10-15
     * @bodyParam id_card_issued_place string Nơi cấp CMND/CCCD. Example: Công an TP.HCM
     * @bodyParam id_card_front file ảnh mặt trước CMND/CCCD. Example: file base 64
     * @bodyParam id_card_back file ảnh mặt sau CMND/CCCD. Example: file base 64
     *
     * @responseFile 200 App/Api/V1/Http/Resources/AdminRestaurant/ShowAdminRestaurantResource.json
     */
    public function update(UpdateRequest $request)
    {
        $restaurant = $this->service->update($request);
        if ($restaurant) {
            return response()->json([
                'status' => 200,
                'message' => __('success'),
                'data' => new AdminRestaurantResource($restaurant)
            ], 200);
        }
        return response()->json([
            'status' => 400,
            'message' => __('fail')
        ], 400);
    }

    /**
     * Đổi mật khẩu
     *
     * ? Đổi mật khẩu hiện tại.
     *
     * @bodyParam old_password string required
     * Mật khẩu cũ của bạn. Example: 123
     *
     * @bodyParam password string required
     * Mật khẩu của bạn. Example: 123456
     *
     * @bodyParam password_confirmation string required
     * Nhập lại mật khẩu của bạn. Example: 123456
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function updatePassword(UpdatePasswordRequest $request)
    {
        $password = bcrypt($request->input('password'));
        $restaurant = auth('restaurant')->user();
        $restaurant->update([
            'password' => $password
        ]);
        return response()->json([
            'status' => 200,
            'message' => __('success'),
        ], 200);
    }

    /**
     * Đăng xuất
     *
     * ? Đăng xuất hiện tại.
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function logout(LogoutRequest $request)
    {
        $restaurant = auth('restaurant')->user();

        if ($restaurant) {
            // Xóa device token khỏi cơ sở dữ liệu
            $restaurant->update(['device_token' => null]);

            // Hủy token (JWT)
            auth('restaurant')->logout();

            return response()->json([
                'status' => 200,
                'message' => __('logout_success'),
            ], 200);
        }

        return response()->json([
            'status' => 401,
            'message' => __('user_not_found'),
        ], 401);
    }


    protected function resolve()
    {
        return Auth::guard('restaurant')->attempt($this->login);
    }


    protected function respondWithToken($token, $deviceToken = null, $businessID = null)
    {
        $restaurant = auth('restaurant')->user();

        $isApproved = $businessID
            ? $restaurant->admin_restaurant_businesses()->where('business_id', $businessID)->where('is_approved', 1)->exists()
            : ($restaurant->is_approved == 1 || $restaurant->admin_restaurant_businesses()->where('is_approved', 1)->exists());

        if ($isApproved) {
            if ($deviceToken) {
                $restaurant->update(['device_token' => $deviceToken]);
            }

            return response()->json([
                'status' => 200,
                'message' => __('login_success'),
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth('restaurant')->factory()->getTTL() * 14400,
                'restaurant' => $restaurant,
                'role' => $restaurant->roles[0]->name
            ]);
        }

        return response()->json([
            'status' => 401,
            'message' => __('your_account_not_approved')
        ], 401);
    }
}
