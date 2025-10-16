<?php

namespace App\Admin\Http\Controllers\Auth;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Http\Requests\Auth\LoginRequest;
use App\Admin\Http\Requests\Auth\ResetPasswordRequest;
use App\Admin\Services\Admin\AdminServiceInterface;
use App\Enums\Admin\AdminStatus;
use Illuminate\Support\Facades\Auth;
use View;

class LoginController extends Controller
{
    public function __construct(
        AdminServiceInterface $service
    ) {
        parent::__construct();
        $this->service = $service;
    }

    private $login;
    public function getView()
    {
        return [
            'index' => 'admin.auth.login'
        ];
    }

    public function index()
    {
        return view($this->view['index']);
    }

    public function login(LoginRequest $request)
    {
        // Lấy thông tin đăng nhập đã được validate
        $this->login = $request->validated();

        // Xử lý đăng nhập
        if ($this->resolve()) {
            $admin = Auth::guard('admin')->user(); // Lấy user sau khi đăng nhập thành công

            // Kiểm tra role của user
            if (!$admin->hasRole('superAdmin')) {
                // Nếu không phải superAdmin hoặc partner, kiểm tra trạng thái
                if (!$admin->is_active) {
                    Auth::guard('admin')->logout(); // Đăng xuất ngay nếu không thỏa mãn điều kiện
                    return back()->with('error', __('your_account_not_active'));
                }
            }

            // Nếu thỏa mãn điều kiện, tiếp tục
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))->with('success', __('login_success'));
        }

        // Nếu không thành công, trả về lỗi
        return back()->with('error', __('username_or_password_incorrect'));
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $instance = $this->service->updateTokenPassword($request)
                ->generateRouteGetPassword('admin.password.reset.edit')
                ->getInstance();

            $username = $request->input('email');
            $resetLink = $instance['url'];

            // Tạo nội dung email từ Blade
            $content = View::make('emails.reset_password_admin', [
                'username' => $username,
                'resetLink' => $resetLink
            ])->render();

            // Gửi email
            sendMail(__('forgot_password'), $content, [$request->input('email')]);

            return back()->with('success', __('send_email_success'));
        } catch (\Throwable $th) {
            return back()->with('error', __('fail'));
        }
    }

    protected function resolve()
    {
        // Xác thực người dùng thông qua guard 'admin'
        return Auth::guard('admin')->attempt($this->login, true);
    }
}
