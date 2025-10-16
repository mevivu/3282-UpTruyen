<?php

namespace App\Traits;

use App\Models\Customer;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

trait JwtService
{
    protected function respondWithToken($token, $refreshToken): JsonResponse
    {
        $ttl = config('jwt.ttl');

        return response()->json([
            'access_token' => $token,
            'refresh_token' => $refreshToken,
            'expires_in' => $ttl * 60,
        ]);
    }

    private function createRefreshToken($user, $guard)
    {
        $now = time();

        $data = [
            'sub' => $user->getKey(), // claim bắt buộc
            'iat' => $now,            // thời điểm tạo
            'exp' => $now + config('jwt.refresh_ttl', 20160) * 60, // TTL mặc định phút → giây
            'nbf' => $now,
            'jti' => uniqid(),
            'user_id' => $user->id,
            'guard' => $guard,
            'random' => rand() . $now,
            'is_refresh_token' => true,
        ];

        return JWTAuth::getJWTProvider()->encode($data);
    }


    /**
     * Login user based on guard type
     */
    public function loginUser(Request $request, string $guard): JsonResponse
    {
        $credentials = $request->validated();

        if ($token = Auth::guard($guard)->attempt($credentials)) {
            $user = Auth::guard($guard)->user();
            if (!$user->is_email_verified) {
                return response()->json([
                    'status' => 401,
                    'message' => 'Tài khoản của bạn chưa được kích hoạt.'
                ]);
            }
            $refreshToken = $this->createRefreshToken($user, $guard);
            return $this->respondWithToken($token, $refreshToken);
        }

        return response()->json([
            'status' => 401,
            'message' => __('Thông tin đăng nhập chưa chính xác.')
        ], 401);
    }

    /**
     * Logout user based on guard
     */
    public function logoutUser(string $guard): JsonResponse
    {
        Auth::guard($guard)->logout();

        return response()->json(['status' => 200, 'message' => 'Đăng xuất thành công.']);
    }

    /**
     * Refresh token with guard awareness
     */
    public function refreshToken(Request $request): JsonResponse
    {
        $data = $request->validated();
        $refreshToken = $data['refresh_token'];

        try {
            $decoded = JWTAuth::setToken($refreshToken)->getPayload();

            if (!$decoded->get('is_refresh_token', false)) {
                return response()->json(['message' => 'Invalid token type.'], 401);
            }

            $userId = $decoded->get('user_id');
            $guard = $decoded->get('guard');

            $user = Customer::find($userId);

            if (!$user) {
                return response()->json(['message' => 'User not found.'], 404);
            }

            // Tạo token mới với guard tương ứng
            $newToken = Auth::guard($guard)->login($user);
            $newRefreshToken = $this->createRefreshToken($user, $guard);

            return $this->respondWithToken($newToken, $newRefreshToken);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Invalid token.',
                'error' => $e->getMessage()
            ], 401);
        }
    }
}
