<?php

namespace App\Http\Controllers;

use CKSource\CKFinderBridge\Controller\CKFinderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Psr\Container\ContainerInterface;
use Symfony\Component\HttpKernel\HttpKernelInterface;

class CustomCKFinderController extends CKFinderController
{
    /**
     * Xử lý request cho CKFinder connector
     */
    public function requestAction(ContainerInterface $container, Request $request)
    {
        // Kiểm tra đăng nhập trước
        if (!auth('admin')->user()) {
            return response('Unauthorized', 401);
        }

        // Lấy connector từ container sau khi đã tùy chỉnh
        $connector = $this->getCustomCKFinder($container);

        // Xử lý request
        $enableDebugMode = config('ckfinder.debug');
        return $connector->handle($request, HttpKernelInterface::MASTER_REQUEST, !$enableDebugMode);
    }

    /**
     * Hiển thị giao diện CKFinder browser
     */
    public function browserAction(ContainerInterface $container, Request $request)
    {
        // Kiểm tra đăng nhập trước
        if (!auth('admin')->user()) {
            return redirect('/login');
        }

        // Đăng ký CKFinder đã được tùy chỉnh vào container
        $this->getCustomCKFinder($container);

        // Trả về view mặc định
        return view('ckfinder::browser');
    }

    /**
     * Tạo và trả về đối tượng CKFinder đã được tùy chỉnh
     */
    protected function getCustomCKFinder(ContainerInterface $container)
    {
        // Lấy user ID từ Auth
        $userId = auth('admin')->id();

        // Lấy config mặc định
        $config = config('ckfinder');

        // Sửa đổi config để chỉ hiển thị thư mục của user
        if ($userId) {
            // Đảm bảo thư mục tồn tại
            $userDir = public_path('/userfiles/' . $userId);
            if (!file_exists($userDir)) {
                mkdir($userDir, 0755, true);
                mkdir($userDir . '/files', 0755, true);
                mkdir($userDir . '/images', 0755, true);
            }

            // Sửa đổi cấu hình backend
            $config['backends']['default']['baseUrl'] = config('app.url') . '/userfiles/' . $userId . '/';
            $config['backends']['default']['root'] = public_path('/userfiles/' . $userId . '/');
        }

        // Ghi đè hàm xác thực
        $config['authentication'] = function () {
            return true;
        };

        // Tạo connector mới với config đã tùy chỉnh
        $connector = new \CKSource\CKFinder\CKFinder($config);

        // Lưu lại vào container để các phần khác có thể sử dụng
        app()->singleton('ckfinder.connector', function () use ($connector) {
            return $connector;
        });

        return $connector;
    }
}
