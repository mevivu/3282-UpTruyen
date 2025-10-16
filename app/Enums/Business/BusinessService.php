<?php

namespace App\Enums\Business;

use App\Models\Business;
use BenSampo\Enum\Enum;
use BenSampo\Enum\Contracts\LocalizedEnum;

final class BusinessService extends Enum implements LocalizedEnum
{
    //BỔ SUNG KHI THÊM DỊCH VỤ MỚI
    const BikeDriver = 1; // Tài xế xe máy
    const CarDriver = 2; // Tài xế xe ô tô

    public static function getBadge($value): string
    {
        //BỔ SUNG KHI THÊM DỊCH VỤ MỚI
        switch ($value) {
            case self::BikeDriver:
                return '<span class="badge bg-primary">Tài xế xe máy</span>';
            case self::CarDriver:
                return '<span class="badge bg-success">Tài xế xe ô tô</span>';
            default:
                return '<span class="badge bg-light">Không xác định</span>';
        }
    }

    public static function getIcon($value): string
    {
        //BỔ SUNG KHI THÊM DỊCH VỤ MỚI
        switch ($value) {
            case self::BikeDriver:
                return '<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M428-520h-70 150-80ZM200-200q-83 0-141.5-58.5T0-400q0-83 58.5-141.5T200-600h464l-80-80H440v-80h143q16 0 30.5 6t25.5 17l139 139q78 6 130 63t52 135q0 83-58.5 141.5T760-200q-83 0-141.5-58.5T560-400q0-18 2.5-35.5T572-470L462-360h-66q-14 70-69 115t-127 45Zm560-80q50 0 85-35t35-85q0-50-35-85t-85-35q-50 0-85 35t-35 85q0 50 35 85t85 35Zm-560 0q38 0 68.5-22t43.5-58H200v-80h112q-13-36-43.5-58T200-520q-50 0-85 35t-35 85q0 50 35 85t85 35Zm198-160h30l80-80H358q15 17 25 37t15 43Z"/></svg>';
            case self::CarDriver:
                return '<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M240-200v40q0 17-11.5 28.5T200-120h-40q-17 0-28.5-11.5T120-160v-320l84-240q6-18 21.5-29t34.5-11h440q19 0 34.5 11t21.5 29l84 240v320q0 17-11.5 28.5T800-120h-40q-17 0-28.5-11.5T720-160v-40H240Zm-8-360h496l-42-120H274l-42 120Zm-32 80v200-200Zm100 160q25 0 42.5-17.5T360-380q0-25-17.5-42.5T300-440q-25 0-42.5 17.5T240-380q0 25 17.5 42.5T300-320Zm360 0q25 0 42.5-17.5T720-380q0-25-17.5-42.5T660-440q-25 0-42.5 17.5T600-380q0 25 17.5 42.5T660-320Zm-460 40h560v-200H200v200Z"/></svg>';
            default:
                return '<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="m175-120-56-56 410-410q-18-42-5-95t57-95q53-53 118-62t106 32q41 41 32 106t-62 118q-42 44-95 57t-95-5l-50 50 304 304-56 56-304-302-304 302Zm118-342L173-582q-54-54-54-129t54-129l248 250-128 128Z"/></svg>';
        }
    }

    public static function getOptionFlags($value, $businessId = null): array
    {
        if ($businessId) {
            $business = Business::find($businessId);
            $is_bidding = $business->is_bidding;
        } else {
            $is_bidding = false;
        }
        //BỔ SUNG KHI THÊM DỊCH VỤ MỚI
        switch ($value) {
            case self::BikeDriver:
                return [
                    'is_driver' => true,
                    'is_worker' => false,
                    'is_food_delivery' => false,
                    'is_fixed_price' => true,
                    'is_bidding' => false,
                ];
            case self::CarDriver:
                return [
                    'is_driver' => true,
                    'is_worker' => false,
                    'is_food_delivery' => false,
                    'is_fixed_price' => true,
                    'is_bidding' => false,
                ];
            default:
                return [
                    'is_driver' => false,
                    'is_worker' => true,
                    'is_food_delivery' => false,
                    'is_fixed_price' => true,
                    'is_bidding' => false,
                ];
        }
    }
}
