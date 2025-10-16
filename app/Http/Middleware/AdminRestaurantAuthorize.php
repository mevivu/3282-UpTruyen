<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class AdminRestaurantAuthorize extends Middleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        // Kiểm tra nếu người dùng đã đăng nhập qua auth('restaurant')
        $user = auth('restaurant')->user();

        if ($user && $user->hasRole('restaurantEmployee')) {
            // Trường hợp user có role là 'restaurantEmployee', chặn và trả về lỗi
            return response()->json([
                'status' => 403,
                'message' => __('not_allow')
            ], 403);
        }

        // Tiếp tục nếu không bị chặn
        return $next($request);
    }
}
