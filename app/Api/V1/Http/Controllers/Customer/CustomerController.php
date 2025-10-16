<?php

namespace App\Api\V1\Http\Controllers\Customer;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Traits\AuthService;
use App\Api\V1\Http\Requests\Customer\{RegisterRequest, LoginRequest, PasswordResetUpdateRequest, RefreshTokenRequest, ResendOTPRequest, ResetPasswordRequest, UpdateRequest, UpdatePasswordRequest, VerifyRequest};
use App\Api\V1\Repositories\Customer\CustomerRepositoryInterface;
use App\Api\V1\Services\Customer\CustomerServiceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Api\V1\Http\Resources\Customer\CustomerResource;
use App\Mail\Authentication;
use App\Traits\JwtService;
use Carbon\Carbon;
use Mail;

/**
 * @group Khách hàng
 */

class CustomerController extends Controller
{
    use AuthService, JwtService;
    private $login;
    public function __construct(
        CustomerRepositoryInterface $repository,
        CustomerServiceInterface $service
    ) {
        $this->repository = $repository;
        $this->service = $service;
    }

    /**
     * Xác thực tài khoản
     *
     * Dùng để xác thực tài khoản khi đăng ký kích hoạt tài khoản hoặc khi quên mật khẩu.
     *
     * @headersParam X-TOKEN-ACCESS string
     * token để lấy dữ liệu. Example: ijCCtggxLEkG3Yg8hNKZJvMM4EA1Rw4VjVvyIOb7
     *
     * @bodyParam email string required
     * Email Của bạn. Example: example@gmail.com
     *
     * @bodyParam token_active_account string required
     * Mã OTP xác thực tài khoản. Example: 1234
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function verify(VerifyRequest $request)
    {
        $user = $this->repository->findByField('customer_email', $request->input('customer_email'));
        if ($user && $user->token_active_account == $request->input('token_active_account') && $user->token_expiration > Carbon::now()) {
            $this->repository->update($user->id, [
                'token_active_account' => null,
                'token_expiration' => null,
                'is_email_verified' => 1,
            ]);
            return response()->json([
                'status' => 200,
                'message' => __('Thực hiện thành công.')
            ]);
        }
        return response()->json([
            'status' => 400,
            'message' => __('Mã xác thực chưa chính xác hoặc đã hết hạn.')
        ], 400);
    }

    /**
     * Gửi lại mã xác minh
     *
     * Gửi lại mã xác minh khi người dùng chưa nhận được mã hoặc không nhập mà mã hết hạn.
     *
     * @headersParam X-TOKEN-ACCESS string
     * token để lấy dữ liệu. Example: ijCCtggxLEkG3Yg8hNKZJvMM4EA1Rw4VjVvyIOb7
     *
     * @bodyParam email string required
     * Email Của bạn. Example: example@gmail.com
     *
     * @response 200 {
     *      "status": 200,
     *      "message": "Thực hiện thành công. Mã xác nhận đã được gửi về email của bạn."
     * }
     */
    public function resendOTP(ResendOTPRequest $request)
    {
        $customer = $this->repository->findByField('customer_email', $request->input('email'));
        $customer->token_active_account = random_int(10000, 99999);
        $customer->token_expiration = Carbon::now()->addMinutes(30);
        $customer->save();
        Mail::to($customer['customer_email'])->send(new Authentication($customer));

        return response()->json([
            'status' => 200,
            'message' => __('Thực hiện thành công. Mã xác nhận đã được gửi về email của bạn.')
        ]);
    }


    /**
     * Cập nhật mật khẩu (Quên mật khẩu)
     *
     * ? Dùng để đổi mật khẩu mới khi đã xác minh thành công.
     *
     * @bodyParam customer_email string required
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
    public function resetPasswordUpdate(PasswordResetUpdateRequest $request)
    {
        $customer = $this->repository->findByField('customer_email', $request->input('customer_email'));
        $password = bcrypt($request->input('password'));
        $this->repository->update($customer->id, [
            'password' => $password,
        ]);
        return response()->json([
            'status' => 200,
            'message' => __('success')
        ]);
    }

    /**
     * Tài khoản của tôi - KH
     *
     * ? Lấy thông tin tài khoản của tôi ( sau khi đã đăng nhập )
     *
     * <b>Giới tính khách hàng ( customer_gender )</b>
     * - 0: Chưa xác định
     * - 1: Nam
     * - 2: Nữ
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Customer/ShowCustomerResource.json
     */
    public function my_account_info(Request $request)
    {
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => new CustomerResource($request->user())
        ]);
    }
    /**
     * Đăng ký - KH
     *
     * ? Đăng ký Khách hàng mới trên App Khách hàng.
     *
     * @bodyParam username string required
     * Tên đăng nhập của Khách hàng, Là một <b>SỐ ĐIỆN THOẠI</b>. <br /><b>Ví dụ:</b> 0707070444. Example: 0707070444
     *
     * @bodyParam password string required
     * Mật khẩu của Khách hàng. <br /><b>Ví dụ:</b> 123456. Example: 123456
     *
     * @bodyParam customer_lastname string required
     * Họ và tên lót của Khách hàng. <br /><b>Ví dụ:</b> Nguyễn Văn. Example: Nguyễn Văn
     *
     * @bodyParam customer_firstname string required
     * Tên của Khách hàng. <br /><b>Ví dụ:</b> Toàn. Example: Toàn
     *
     * @bodyParam customer_email string
     * Email của Khách hàng. <br /><b>Ví dụ:</b> example@gmail.com. Example: example@gmail.com
     *
     * @bodyParam customer_birthday date
     * Ngày sinh của Khách hàng. <br /><b>Ví dụ:</b> 1995-05-04. Example: 1995-05-04
     *
     * @bodyParam customer_gender integer
     * Giới tính của Khách hàng. <br /><b>Ví dụ:</b> <br /><ul><li>0: Khác</li><li>1: Nam</li><li>2: Nữ</li></ul>. Example: 1
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function register(RegisterRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->service->store($request);
            },
        );
    }
    /**
     * Đăng nhập - KH
     *
     * ? API này để Đăng nhập tài khoản. <br />
     *
     * <b>Giới tính khách hàng ( customer_gender )</b>
     * - 0: Chưa xác định
     * - 1: Nam
     * - 2: Nữ
     *
     * @bodyParam username string required
     * Tên đăng nhập. Example: mevivu
     *
     * @bodyParam password string required
     * Mật khẩu của bạn. Example: 123456
     *
     * @bodyParam customer_deviceToken string
     * Device Token của khách hàng. <br /><b>Ví dụ:</b> ABCDEF. Example: ABCDEF
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Customer/AuthCustomerResource.json
     */
    public function login(LoginRequest $request)
    {
        return $this->loginUser($request, 'customer');
    }

    /**
     * Làm mới token - KH
     *
     * ? Sử dụng refresh token để lấy access token mới.
     *
     * @bodyParam refresh_token string required
     * Refresh token được cấp khi đăng nhập. Example: eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Customer/AuthCustomerResource.json
     */
    public function refresh(RefreshTokenRequest $request)
    {
        return $this->refreshToken($request);
    }

    /**
     * Cập nhật tài khoản - KH
     *
     * ? Cập nhật thông tin tài khoản nhân viên hiện tại. Trong đó có:
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @bodyParam username string required
     * Tên đăng nhập của Khách hàng là 1 Số điện thoại. <br /><b>Ví dụ:</b> 0707070444. Example: 0707070444
     *
     * @bodyParam customer_lastname string required
     * Họ và tên lót của Khách hàng. <br /><b>Ví dụ:</b> Nguyễn Văn. Example: Nguyễn Văn
     *
     * @bodyParam customer_firstname string required
     * Tên của Khách hàng. <br /><b>Ví dụ:</b> Toàn. Example: Toàn
     *
     * @bodyParam customer_email string
     * Email của Khách hàng. <br /><b>Ví dụ:</b> example@gmail.com. Example: example@gmail.com
     *
     * @bodyParam customer_address string
     * Địa chỉ của Khách hàng. <br /><b>Ví dụ:</b> 998/42/15 Quang Trung P.8, Q. Gò Vấp, TP.HCM. Example: 123 Hùng Vương
     *
     * @bodyParam customer_birthday date
     * Ngày sinh của Khách hàng. <br /><b>Ví dụ:</b> 1995-05-04. Example: 1995-05-04
     *
     * @bodyParam customer_gender integer
     * Giới tính của Khách hàng. <br /><b>Ví dụ:</b> <br /><ul><li>0: Khác</li><li>1: Nam</li><li>2: Nữ</li></ul>. Example: 1
     *
     * @bodyParam customer_citizenid_number string
     * Số căn cước của Khách hàng. <br /><b>Ví dụ:</b> 079096006156. Example: 079096006156
     *
     * @bodyParam customer_citizenid_date date
     * Ngày cấp căn cước của Khách hàng. <br /><b>Ví dụ:</b> 2024-09-09. Example: 2024-04-04
     *
     * @bodyParam customer_citizenid_place string
     * Nơi cấp căn cước của Khách hàng. <br /><b>Ví dụ:</b> Công An TP. HCM. Example: Công An HCM
     *
     * @bodyParam customer_citizenid_imagefront_base64 string
     * Mã base64 của hình căn cước công dân mặt trước Khách hàng
     *
     * @bodyParam customer_citizenid_imageback_base64 string
     * Mã base64 của hình căn cước công dân mặt sau Khách hàng
     *
     * @bodyParam customer_avatar_base64 string
     * Mã base64 của hình đại diện Khách hàng
     *
     * @bodyParam customer_description string
     * Mô tả Khách hàng. Example: Mô tả
     *
     * @bodyParam customer_deviceToken string
     * Device Token của khách hàng. <br /><b>Ví dụ:</b> ABCDEF. Example: ABCDEF
     *
     * @responseFile 200 App/Api/V1/Http/Resources/Customer/ShowCustomerResource.json
     */
    public function update(UpdateRequest $request)
    {
        $customer = $this->service->update($request);
        if ($customer) {
            return response()->json([
                'status' => 200,
                'message' => __('success'),
                'data' => new CustomerResource($customer)
            ], 200);
        }
        return response()->json([
            'status' => 400,
            'message' => __('fail')
        ], 400);
    }

    /**
     * Cập nhật mật khẩu - KH
     *
     * ? Cập nhật mật khẩu Khách hàng hiện tại.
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
        $customer = auth('customer')->user();
        $this->repository->update($customer->id, [
            'password' => $password
        ]);
        return response()->json([
            'status' => 200,
            'message' => __('success'),
        ], 200);
    }

    /**
     * Quên mật khẩu
     *
     * ? Lấy lại mật khẩu khi Khách hàng quên mật khẩu. <b>OTP tới Email</b>
     *
     * @bodyParam email string required
     * Tên đăng nhập Của bạn. Example: 0707070444
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $customer = $this->repository->findByField('customer_email', $request->input('customer_email'));
        $customer->token_active_account = random_int(100000, 999999);
        $customer->token_expiration = Carbon::now()->addMinutes(30);
        $customer->save();
        Mail::to($customer['customer_email'])->send(new Authentication($customer));

        return response()->json([
            'status' => 200,
            'message' => __('Thực hiện thành công. Mã xác nhận đã được gửi về email của bạn.')
        ]);
    }

    /**
     * Đăng xuất - KH
     *
     * ? Đăng xuất Khách hàng hiện tại.
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function logout()
    {
        $customer = auth('customer')->user();

        if ($customer) {
            $this->repository->update($customer->id, [
                'customer_deviceToken' => null,
            ]);
            // Hủy token (JWT)
            auth('customer')->logout();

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
        return Auth::guard('customer')->attempt($this->login);
    }
}
