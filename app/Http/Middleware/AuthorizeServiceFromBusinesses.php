<?php

namespace App\Http\Middleware;

use Closure;

class AuthorizeServiceFromBusinesses
{
    public function handle($request, Closure $next, $serviceId)
    {
        // Lấy thông tin người dùng đăng nhập qua auth('admin')
        $admin = auth('admin')->user();

        // Kiểm tra nếu không phải superAdmin
        if (!$admin || !$admin->hasRole('superAdmin')) {
            // Nếu user có role 'partner'
            if ($admin->hasRole('partner')) {
                // Kiểm tra xem admin có quyền truy cập service thông qua businesses
                $hasServiceAccess = $admin->businesses
                    ->flatMap->services
                    ->contains('service_id', $serviceId);

                if ($hasServiceAccess) {
                    // Có quyền, cho phép tiếp tục
                    return $next($request);
                }

                // Nếu không có quyền, chuyển hướng về route admin.dashboard
                return redirect()->route('admin.dashboard')->withErrors([
                    'message' => __('not_allow')
                ]);
            }

            // Trường hợp không phải superAdmin hoặc partner, chặn truy cập
            return redirect()->route('admin.dashboard')->withErrors([
                'message' => __('not_allow')
            ]);
        }

        // Nếu là superAdmin, tiếp tục xử lý
        return $next($request);
    }
}
