<?php

namespace App\Api\V1\Http\Controllers\AdminRestaurant;

use App\Admin\Http\Controllers\Controller;
use App\Admin\Repositories\Restaurant\RestaurantRepositoryInterface;
use App\Admin\Traits\Roles;
use App\Api\V1\Http\Requests\AdminRestaurant\AdminRestaurantRequest;
use App\Api\V1\Http\Resources\AdminRestaurant\RestaurantEmployeeResource;
use App\Api\V1\Http\Resources\Restaurant\RestaurantBasicResource;
use App\Api\V1\Repositories\AdminRestaurant\AdminRestaurantRepositoryInterface;
use App\Api\V1\Services\AdminRestaurant\AdminRestaurantServiceInterface;
use App\Enums\Admin\AdminGender;

/**
 * @group QL Nhân viên nhà hàng
 */

class RestaurantEmployeeController extends Controller
{
    use Roles;
    protected $restaurantRepository;
    public function __construct(
        AdminRestaurantRepositoryInterface $repository,
        RestaurantRepositoryInterface $restaurantRepository,
        AdminRestaurantServiceInterface $service
    ) {
        $this->repository = $repository;
        $this->restaurantRepository = $restaurantRepository;
        $this->service = $service;
    }

    /**
     * Danh sách nhân viên
     *
     * ? Lấy danh sách nhân viên
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/AdminRestaurant/AllAdminRestaurantResource.json
     */
    public function index()
    {
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => RestaurantEmployeeResource::collection(auth()->user()->restaurant_employees)
        ]);
    }

    /**
     * Lấy thông tin để tạo nhân viên
     *
     * ? Lấy thông tin để tạo nhân viên
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/AdminRestaurant/CreateAdminRestaurantResource.json
     */
    public function create()
    {
        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => [
                'restaurants' => RestaurantBasicResource::collection(auth()->user()->restaurants),
                'gender' => AdminGender::asSelectArray(),
                'roles' => [
                    $this->getRoleRestaurantEmployee() => 'Nhân viên nhà hàng',
                    $this->getRoleRestaurant() => 'Admin nhà hàng',
                ]
            ]
        ]);
    }

    /**
     * Lấy thông tin để sửa nhân viên
     *
     * ? Lấy thông tin để sửa nhân viên
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @responseFile 200 App/Api/V1/Http/Resources/AdminRestaurant/EditAdminRestaurantResource.json
     */
    public function edit($id)
    {
        $instance = $this->repository->findOrFail($id);

        return response()->json([
            'status' => 200,
            'message' => __('success'),
            'data' => [
                'restaurant_employee' => $instance,
                'gender' => AdminGender::asSelectArray(),
                'restaurants' => RestaurantBasicResource::collection(auth()->user()->restaurants),
                'roles' => [
                    $this->getRoleRestaurantEmployee() => 'Nhân viên nhà hàng',
                    $this->getRoleRestaurant() => 'Admin nhà hàng',
                ]
            ]
        ]);
    }

    /**
     * Tạo nhân viên
     *
     * ? Tạo nhân viên nhà hàng.
     *
     * <b>Giới tính nhân viên ( gender )</b>
     * - 0: Chưa xác định
     * - 1: Nam
     * - 2: Nữ
     *
     * <b>Trạng thái nhân viên ( is_approved )</b>
     * - 0: Chưa duyệt
     * - 1: Đã duyệt
     *
     * <b>Vai trò nhân viên ( roles )</b>
     * - restaurantEmployee: Nhân viên nhà hàng
     * - restaurant: Admin nhà hàng
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @bodyParam phone string required Số điện thoại hợp lệ, duy nhất. Example: 0912345678
     * @bodyParam password string required Mật khẩu tài khoản, cần nhập lại để xác nhận. Example: secret123
     * @bodyParam password_confirmation string required Xác nhận mật khẩu. Example: secret123
     * @bodyParam birthday date Ngày sinh theo định dạng Y-m-d. Example: 1990-01-01
     * @bodyParam gender integer Giới tính. Example: 1
     * @bodyParam avatar file file base64 ảnh đại diện. Example: file base 64
     * @bodyParam is_approved required Trạng thái của tài khoản. Example: 1
     * @bodyParam description string Mô tả hoặc ghi chú thêm về tài khoản. Example: Quản lý hệ thống
     * @bodyParam id_card string Số CMND/CCCD, duy nhất. Example: 012345678901
     * @bodyParam id_card_issued_date date Ngày cấp CMND/CCCD theo định dạng Y-m-d. Example: 2010-05-20
     * @bodyParam id_card_issued_place string Nơi cấp CMND/CCCD. Example: Công an TP.HCM
     * @bodyParam id_card_front file file base64 ảnh mặt trước CMND/CCCD. Example: file base 64
     * @bodyParam id_card_back file file base64 ảnh mặt sau CMND/CCCD. Example: file base 64
     * @bodyParam restaurant_id mixed ID nhà hàng liên kết với tài khoản. Example: [1,2]
     * @bodyParam roles string required Vai trò nhân viên nhà hàng. Example: "restaurantEmployee"
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function store(AdminRestaurantRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->service->storeRestaurantEmployee($request);
            },
        );
    }
    /**
     * Cập nhật nhân viên
     *
     * ? Cập nhật nhân viên nhà hàng.
     *
     * <b>Giới tính nhân viên ( gender )</b>
     * - 0: Chưa xác định
     * - 1: Nam
     * - 2: Nữ
     *
     * <b>Trạng thái nhân viên ( is_approved )</b>
     * - 0: Chưa duyệt
     * - 1: Đã duyệt
     *
     * <b>Vai trò nhân viên ( roles )</b>
     * - restaurantEmployee: Nhân viên nhà hàng
     * - restaurant: Admin nhà hàng
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @bodyParam phone string required Số điện thoại hợp lệ, duy nhất. Example: 0912345678
     * @bodyParam password string Mật khẩu tài khoản, cần nhập lại để xác nhận. Example: secret123
     * @bodyParam password_confirmation string Xác nhận mật khẩu. Example: secret123
     * @bodyParam birthday date Ngày sinh theo định dạng Y-m-d. Example: 1990-01-01
     * @bodyParam gender integer Giới tính. Example: 1
     * @bodyParam avatar file file base64 ảnh đại diện. Example: file base 64
     * @bodyParam is_approved required Trạng thái của tài khoản. Example: 1
     * @bodyParam description string Mô tả hoặc ghi chú thêm về tài khoản. Example: Quản lý hệ thống
     * @bodyParam id_card string Số CMND/CCCD, duy nhất. Example: 012345678901
     * @bodyParam id_card_issued_date date Ngày cấp CMND/CCCD theo định dạng Y-m-d. Example: 2010-05-20
     * @bodyParam id_card_issued_place string Nơi cấp CMND/CCCD. Example: Công an TP.HCM
     * @bodyParam id_card_front file file base64 ảnh mặt trước CMND/CCCD. Example: file base 64
     * @bodyParam id_card_back file file base64 ảnh mặt sau CMND/CCCD. Example: file base 64
     * @bodyParam restaurant_id mixed ID nhà hàng liên kết với tài khoản. Example: [1,2]
     * @bodyParam roles string required Vai trò nhân viên nhà hàng. Example: "restaurantEmployee"
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function update(AdminRestaurantRequest $request)
    {
        return $this->handleApiResponse(
            function () use ($request) {
                return $this->service->updateRestaurantEmployee($request);
            },
        );
    }

    /**
     * Xóa nhân viên
     *
     * ? Xóa nhân viên nhà hàng.
     *
     * @authenticated Authorization string required
     * access_token được cấp sau khi đăng nhập. Example: Bearer 1|WhUre3Td7hThZ8sNhivpt7YYSxJBWk17rdndVO8K
     *
     * @pathParam id integer required
     * ID của nhân viên. Example: 1
     *
     * @responseFile 200 App/Api/V1/Http/Resources/BaseResource.json
     */
    public function delete($id)
    {
        return $this->handleApiResponse(
            function () use ($id) {
                return $this->service->delete($id);
            },
        );
    }
}
