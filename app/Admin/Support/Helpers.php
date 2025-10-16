<?php

use App\Mail\SendMail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;
use App\Models\{Admin, Role, Setting};

if (!function_exists('getEmployeeRoles')) {
    /**
     * Lấy danh sách vai trò nhân viên
     */
    function getEmployeeRoles()
    {
        $currentUser = auth('admin')->user();

        // Nếu là SuperAdmin, trả về tất cả roles
        if ($currentUser && $currentUser->hasRole('superAdmin')) {
            $roles = Role::whereIn('name', [
                'businessStaff',
                'productionStaff',
                'warehouseStaff',
                'procurementStaff',
                'accountingStaff',
                'businessManager',
                'productionManager',
                'warehouseManager',
                'procurementManager',
                'accountingManager',
                'businessAdmin',
                'rdStaff',
                'rdManager'
            ])->get();

            return $roles;
        }

        // Nếu là Manager, chỉ lấy roleStaff cùng loại
        if ($currentUser && isManager()) {
            $userRoles = $currentUser->roles->pluck('name')->toArray();
            $allowedRoles = [];

            if (in_array('businessManager', $userRoles)) {
                $allowedRoles[] = 'businessStaff';
            }
            if (in_array('productionManager', $userRoles)) {
                $allowedRoles[] = 'productionStaff';
            }
            if (in_array('warehouseManager', $userRoles)) {
                $allowedRoles[] = 'warehouseStaff';
            }
            if (in_array('procurementManager', $userRoles)) {
                $allowedRoles[] = 'procurementStaff';
            }
            if (in_array('accountingManager', $userRoles)) {
                $allowedRoles[] = 'accountingStaff';
            }

            if (in_array('businessAdmin', $userRoles)) {
                $allowedRoles[] = 'businessStaff';
                $allowedRoles[] = 'businessManager';
            }

            if (in_array('rdManager', $userRoles)) {
                $allowedRoles[] = 'rdStaff';
            }

            $roles = Role::whereIn('name', $allowedRoles)->get();

            return $roles;
        }

        // Mặc định trả về collection rỗng
        return collect();
    }
}

if (!function_exists('getCustomerRoles')) {
    /**
     * Lấy danh sách vai trò khách hàng
     */
    function getCustomerRoles()
    {
        $roles = Role::whereIn('name', [
            'customer',
        ])->get();

        return $roles;
    }
}

if (!function_exists('isManager')) {
    function isManager()
    {
        return auth('admin')->user()->hasAnyRole([
            'businessManager',
            'productionManager',
            'warehouseManager',
            'procurementManager',
            'accountingManager',
            'businessAdmin',
            'rdManager'
        ]);
    }
}

if (!function_exists('isEmployee')) {
    function isEmployee()
    {
        return auth('admin')->user()->hasAnyRole([
            'businessStaff',
            'productionStaff',
            'warehouseStaff',
            'procurementStaff',
            'accountingStaff',
            'rdStaff'
        ]);
    }
}

if (!function_exists('isSuperAdmin')) {
    function isSuperAdmin()
    {
        return auth('admin')->user()->hasRole('superAdmin');
    }
}

if (!function_exists('hasRole')) {
    function hasRole($roleName)
    {
        return auth('admin')->check() && auth('admin')->user()->hasRole($roleName);
    }
}

if (!function_exists('getAdminByRole')) {
    function getAdminByRole($roles)
    {
        return Admin::whereHas('roles', function ($query) use ($roles) {
            $query->whereIn('name', $roles);
        })->get();
    }
}


if (!function_exists('haversine_distance')) {
    /**
     * Tính khoảng cách giữa 2 điểm theo công thức Haversine (đơn vị km)
     *
     * @param float $lat1 Vĩ độ điểm 1
     * @param float $lon1 Kinh độ điểm 1
     * @param float $lat2 Vĩ độ điểm 2
     * @param float $lon2 Kinh độ điểm 2
     * @return float
     */
    function haversine_distance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Bán kính Trái đất tính bằng km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c / 1000;
    }
}

if (!function_exists('to_iso8601')) {
    /**
     * Đổi datetime sang ISO 8601.
     */
    function to_iso8601($datetime)
    {
        return $datetime ? \Carbon\Carbon::parse($datetime)->toIso8601String() : null;
    }
}

if (!function_exists('getLightLogo')) {
    function getLightLogo()
    {
        $logo = Setting::firstWhere('setting_key', 'light_site_logo')->plain_value;
        return $logo;
    }
}


if (! function_exists('generate_text_depth_tree')) {
    /**
     * Tạo text theo độ sâu.
     *
     * @param integer $depth
     */
    function generate_text_depth_tree($depth, $word = '-')
    {
        $text = '';
        if ($depth > 0) {
            for ($i = 0; $i < $depth; $i++) {
                $text .= $word;
            }
        }
        return $text;
    }
}

if (! function_exists('uniqid_real')) {
    function uniqid_real($lenght = 13)
    {
        // uniqid gives 13 chars, but you could adjust it to your needs.
        if (function_exists("random_bytes")) {
            $bytes = random_bytes(ceil($lenght / 2));
        } elseif (function_exists("openssl_random_pseudo_bytes")) {
            $bytes = openssl_random_pseudo_bytes(ceil($lenght / 2));
        } else {
            throw new \Exception("no cryptographically secure random function available");
        }
        return Str::upper(substr(bin2hex($bytes), 0, $lenght));
    }
}

if (! function_exists('format_price')) {
    function format_price($price, $positionCurrent = 0)
    {
        if ($positionCurrent == 'left') {
            return config('custom.currency') . number_format($price);
        } else {
            return number_format($price) . ' ' . config('custom.currency');
        }
    }
}

if (!function_exists('format_date')) {
    /**
     * Format a date or return an empty string if the input is null.
     *
     * @param string|\DateTimeInterface|null $date
     * @param string $format
     * @return string
     */
    function format_date($date, $format = 'd-m-Y'): string
    {
        if ($date === null) {
            return '';
        }

        if (is_string($date)) {
            try {
                $date = new \DateTime($date);
            } catch (\Exception $e) {
                return ''; // Return empty string if the date string is invalid
            }
        }

        return $date->format($format);
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime($datetime, $format = null): ?string
    {
        if ($datetime) {
            $format = $format ?: config('custom.format.datetime');
            return date($format, strtotime($datetime));
        }
        return null;
    }
}

// Xác định ở bên Sidebar Admin cái nào được chọn
if (! function_exists('isActiveRoute')) {
    function isActiveRoute($route, $output = "active")
    {
        if (Route::currentRouteName() == $route) return $output;
        return '';
    }
}

// Xác định ở bên Sidebar Admin cái nào được chọn
if (! function_exists('areActiveRoutes')) {
    function areActiveRoutes(array $itemSub, $output = "show")
    {
        foreach ($itemSub as $subArray) {
            if (isset($subArray['routeName']) && $subArray['routeName'] === Route::currentRouteName()) {
                return $output;
            }
        }
        return '';
    }
}

// Gửi Email của hệ thống
if (! function_exists('sendMail')) {
    function sendMail($tieude, $noidung, $arrayEmailnhan)
    {
        foreach ($arrayEmailnhan as $email) {
            Mail::to($email)->send(new SendMail($tieude, $noidung));
        }
    }
}


// Tính thời gian bao nhiêu lâu đến thời điểm hiện tại
if (! function_exists('howLongFromNow')) {
    function howLongFromNow($time)
    {
        $timeNow = time();
        $timePast = strtotime($time);

        $howlong = $timeNow - $timePast; // second

        $howlongMinute = $howlong / 60;

        if ($howlongMinute < 60) {
            return (int)$howlongMinute . " phút trước";
        } else {
            $howlongHour = $howlongMinute / 60;
            if ($howlongHour < 24) {
                return (int)$howlongHour . " tiếng trước";
            } else if ($howlongHour > 24 && $howlongHour < 48) {
                return "1 ngày trước";
            } else {
                return date("H:i, d/m/Y", $timePast);
            }
        }
    }
}

if (!function_exists('calculateDistance')) {
    function calculateDistance($latFrom, $lngFrom, $latTo, $lngTo)
    {
        if (!$latFrom || !$lngFrom || !$latTo || !$lngTo) {
            return null; // Trả về null nếu thiếu tọa độ
        }

        $earthRadius = 6371; // Bán kính Trái Đất (km)

        $latFrom = deg2rad($latFrom);
        $lngFrom = deg2rad($lngFrom);
        $latTo = deg2rad($latTo);
        $lngTo = deg2rad($lngTo);

        $latDelta = $latTo - $latFrom;
        $lngDelta = $lngTo - $lngFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) + cos($latFrom) * cos($latTo) * pow(sin($lngDelta / 2), 2)));

        return round($earthRadius * $angle, 2); // Khoảng cách làm tròn 2 chữ số
    }
}



/**
 * Tính khoảng cách và thời gian di chuyển giữa hai điểm.
 *
 * @param float $latitude1 Vĩ độ điểm 1
 * @param float $longitude1 Kinh độ điểm 1
 * @param float $latitude2 Vĩ độ điểm 2
 * @param float $longitude2 Kinh độ điểm 2
 * @param float $speed Vận tốc di chuyển (km/h), mặc định là 30 km/h
 * @return array Mảng chứa khoảng cách và thời gian ước tính
 */
if (! function_exists('calculateDistanceAndTime')) {
    function calculateDistanceAndTime($latitude1, $longitude1, $latitude2, $longitude2, $speed = 30)
    {
        // Bán kính Trái đất (km)
        $earthRadius = 6371;

        // Đổi vĩ độ và kinh độ sang radian
        $lat1 = deg2rad($latitude1);
        $lon1 = deg2rad($longitude1);
        $lat2 = deg2rad($latitude2);
        $lon2 = deg2rad($longitude2);

        // Công thức Haversine để tính khoảng cách
        $deltaLat = $lat2 - $lat1;
        $deltaLon = $lon2 - $lon1;

        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
            cos($lat1) * cos($lat2) *
            sin($deltaLon / 2) * sin($deltaLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c; // Khoảng cách tính bằng km

        // Tính thời gian ước lượng (giờ)
        $timeInHours = $distance / $speed;

        // Chuyển thời gian sang giờ và phút
        $hours = floor($timeInHours);
        $minutes = round(($timeInHours - $hours) * 60);

        return [
            'distance_km' => round($distance, 2), // Làm tròn khoảng cách 2 chữ số thập phân
            'time' => [
                'hours' => $hours,
                'minutes' => $minutes
            ]
        ];
    }
}
