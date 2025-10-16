<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CKFinderAuth
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userId = Auth::id();
        // Lưu user ID vào session để CKFinder có thể sử dụng
        Session::put('ckfinder_user_id', $userId);

        // Tạo thư mục cho user nếu chưa tồn tại
        $userDir = public_path('/userfiles/' . $userId);
        if (!file_exists($userDir)) {
            mkdir($userDir, 0755, true);
            mkdir($userDir . '/files', 0755, true);
            mkdir($userDir . '/images', 0755, true);
        }

        return $next($request);
    }
}
