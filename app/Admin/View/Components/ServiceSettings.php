<?php

namespace App\Admin\View\Components;

use Illuminate\View\Component;

class ServiceSettings extends Component
{
    public $serviceId;
    public $serviceName;
    public $settingPrefix;
    public $serviceIcon;
    public $business;
    public $settings; // Khai báo biến settings ở đây

    public function __construct($serviceId, $serviceName, $serviceIcon, $business)
    {
        $this->serviceId = $serviceId;
        $this->serviceName = $serviceName;
        $this->serviceIcon = $serviceIcon;
        $this->settingPrefix = $this->getSettingPrefix();
        $this->business = $business;

        $this->settings = [
            'commission' => $this->getSettingValue($this->settingPrefix . '_commission'),
            'rate' => $this->getSettingValue($this->settingPrefix . '_rate'),
            'expiration' => $this->getSettingValue($this->settingPrefix . '_expiration'),
            'base_distance' => $this->getSettingValue($this->settingPrefix . '_basedistance'),
            'base_fare' => $this->getSettingValue($this->settingPrefix . '_basefare'),
            'distance_to_discount' => $this->getSettingValue($this->settingPrefix . '_distance_todiscount'),
            'rate_per_km' => $this->getSettingValue($this->settingPrefix . '_rateperkm'),
            'rate_per_km_discount' => $this->getSettingValue($this->settingPrefix . '_rateperkm_discount'),
        ];
    }

    protected function getSettingValue($settingName)
    {
        return $this->business->settings
            ->where('setting_name', $settingName)
            ->pluck('setting_value')
            ->first();
    }

    protected function getSettingPrefix()
    {
        // BỔ SUNG KHI THÊM DỊCH VỤ MỚI
        $serviceTypes = [
            1 => 'bikedriver',
            2 => 'cardriver',
            3 => 'housecleaner',
            4 => 'electricalrepair',
            5 => 'hvacrepair',
            6 => 'waterproofingservice',
            7 => 'food_delivery',
            8 => 'elderly_care',
        ];

        return $serviceTypes[$this->serviceId] ?? 'service_' . $this->serviceId;
    }

    public function render()
    {
        return view('components.service-settings');
    }
}
