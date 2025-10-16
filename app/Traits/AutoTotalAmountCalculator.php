<?php

namespace App\Traits;

use App\Models\Business;
use DB;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait AutoTotalAmountCalculator
{
    // BỔ SUNG KHI THÊM DỊCH VỤ MỚI
    private const SERVICE_CONFIG = [
        1 => self::DISTANCE_BASED_CONFIG + ['settings_prefix' => 'bikedriver'],
        2 => self::DISTANCE_BASED_CONFIG + ['settings_prefix' => 'cardriver'],
        7 => self::DISTANCE_BASED_CONFIG + ['settings_prefix' => 'food_delivery'],


        3 => self::RATE_BASED_CONFIG + ['setting_name' => 'housecleaner_rate'],
        4 => self::RATE_BASED_CONFIG + ['setting_name' => 'electricalrepair_rate'],
        5 => self::RATE_BASED_CONFIG + ['setting_name' => 'hvacrepair_rate'],
        6 => self::RATE_BASED_CONFIG + ['setting_name' => 'waterproofingservice_rate'],
        8 => self::RATE_BASED_CONFIG + ['setting_name' => 'elderly_care_rate'],
    ];

    private const DISTANCE_BASED_CONFIG = [
        'requires_destination' => true,
        'type' => 'distance_based',
        'required_settings' => [
            'basedistance',
            'basefare',
            'distance_todiscount',
            'rateperkm',
            'rateperkm_discount'
        ]
    ];

    private const RATE_BASED_CONFIG = [
        'requires_destination' => false,
        'type' => 'rate_based'
    ];

    public function getAutoTotalAmountTrait(Request $request)
    {
        try {
            $validated = $request->validated();

            validateOrderLocationsWithinBusinessArea(
                $validated['business_id'],
                $validated['order_fromlocation_latitude'],
                $validated['order_fromlocation_longitude'],
                $validated['order_tolocation_latitude'] ?? null,
                $validated['order_tolocation_longitude'] ?? null
            );
            // Step 2: Get business and settings
            $business = $this->getBusiness($validated['business_id']);
            $businessSettings = $this->getBusinessSettings($business);

            // Step 3: Calculate amount based on service type
            $serviceId = $validated['service_id'];
            $response = $this->calculateAmount($serviceId, $validated, $businessSettings);

            return $response;
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Thực hiện thất bại', 400);
        } catch (Exception $e) {
            throw $e;
            return $this->errorResponse('Có lỗi xảy ra', 500);
        }
    }

    private function validateServiceBelongsToBusiness(Request $request, $value, $fail): void
    {
        $businessId = $request->input('business_id');
        $exists = DB::table('business_service')
            ->where('business_id', $businessId)
            ->where('service_id', $value)
            ->exists();

        if (!$exists) {
            $fail('Dịch vụ không thuộc về doanh nghiệp này.');
        }
    }

    private function getBusiness(int $businessId): Business
    {
        return Business::findOrFail($businessId);
    }

    private function getBusinessSettings(Business $business): array
    {
        return $business->settings->pluck('setting_value', 'setting_name')->toArray();
    }

    private function calculateAmount(int $serviceId, array $validated, array $businessSettings)
    {
        $serviceConfig = self::SERVICE_CONFIG[$serviceId];

        switch ($serviceConfig['type']) {
            case 'distance_based':
                return $this->calculateDistanceBasedAmount($serviceConfig, $validated, $businessSettings);
            case 'rate_based':
                return $this->calculateRateBasedAmount($serviceConfig, $businessSettings);
            default:
                return $this->errorResponse('Loại dịch vụ không được hỗ trợ', 400);
        }
    }

    private function calculateDistanceBasedAmount(array $serviceConfig, array $validated, array $businessSettings)
    {
        $settings = $this->extractDistanceBasedSettings($serviceConfig, $businessSettings);

        if (!$settings) {
            return $this->errorResponse('Doanh nghiệp chưa thiết lập đầy đủ', 400);
        }

        return response()->json($this->calculateAutoDriverService_HaversineFormula(
            $settings['basedistance'],
            $settings['basefare'],
            $settings['rateperkm'],
            $settings['distance_todiscount'],
            $settings['rateperkm_discount'],
            $validated['order_fromlocation_latitude'],
            $validated['order_fromlocation_longitude'],
            $validated['order_tolocation_latitude'] ?? null,
            $validated['order_tolocation_longitude'] ?? null
        ));
    }

    private function calculateRateBasedAmount(array $serviceConfig, array $businessSettings)
    {
        $settingName = $serviceConfig['setting_name'];

        if (!isset($businessSettings[$settingName])) {
            return $this->errorResponse('Doanh nghiệp chưa thiết lập đầy đủ', 400);
        }

        return $this->calculateAuto($businessSettings[$settingName]);
    }

    private function extractDistanceBasedSettings(array $serviceConfig, array $businessSettings): ?array
    {
        $prefix = $serviceConfig['settings_prefix'];
        $requiredSettings = $serviceConfig['required_settings'];
        $settings = [];

        foreach ($requiredSettings as $setting) {
            $fullSettingName = $prefix . '_' . $setting;
            if (!isset($businessSettings[$fullSettingName])) {
                return null; // Missing required setting
            }
            $settings[$setting] = $businessSettings[$fullSettingName];
        }

        return $settings;
    }

    private function errorResponse(string $message, int $status, array $errors = []): JsonResponse
    {
        $response = [
            'status' => $status,
            'message' => $message
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        } else {
            $response['distance'] = $status === 400 ? '' : 0;
            $response['estimated_time'] = $status === 400 ? '' : 0;
            $response['total_amount'] = $status === 400 ? '' : 0;
        }

        return response()->json($response, $status);
    }

    protected function calculateAutoDriverService_HaversineFormula($baseDistance, $baseFare, $ratePerKm, $distanceToDiscount, $ratePerKmDiscount, $fromlocation_latitude, $fromlocation_longitude, $tolocation_latitude, $tolocation_longitude)
    {
        // Tính khoảng cách giữa hai điểm sử dụng Haversine formula
        $earthRadius = 6371; // Bán kính Trái Đất tính bằng km

        // Đổi các giá trị tọa độ từ độ sang radian
        $latFrom = deg2rad($fromlocation_latitude);
        $lonFrom = deg2rad($fromlocation_longitude);
        $latTo = deg2rad($tolocation_latitude);
        $lonTo = deg2rad($tolocation_longitude);

        // Tính khoảng cách giữa hai điểm
        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos($latFrom) * cos($latTo) *
            sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $earthRadius * $c; // Khoảng cách tính bằng km

        // Khởi tạo tổng số tiền
        $totalAmount = 0;

        // Tính toán tổng số tiền dựa trên khoảng cách
        if ($distance <= $baseDistance) {
            $totalAmount = $baseFare;
        } elseif ($distance <= $distanceToDiscount) {
            $totalAmount = $baseFare + (($distance - $baseDistance) * $ratePerKm);
        } else {
            $totalAmount = $baseFare + (($distanceToDiscount - $baseDistance) * $ratePerKm) + (($distance - $distanceToDiscount) * $ratePerKmDiscount);
        }

        // Làm tròn số tiền đến phần nghìn gần nhất
        $totalAmount = round($totalAmount, -3);
        $estimated_time = ($distance / 35) * 60; // Thời gian ước chừng thực hiện đơn ( phút )

        $data = [
            'status' => 200,
            'message' => __('success'),
            'distance' => round($distance, 2),
            'estimated_time' => round($estimated_time, 2),
            'total_amount' => $totalAmount
        ];

        return $data;
    }

    protected function calculateAuto($servicePrice)
    {
        $data = [
            'status' => 200,
            'message' => __('success'),
            'distance' => 0,
            'estimated_time' => 0,
            'total_amount' => (int) $servicePrice
        ];
        return $data;
    }
}
