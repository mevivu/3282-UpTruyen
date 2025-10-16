<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Setting;
use App\Traits\NotifiesViaFirebase;

class NotificationService
{
    use NotifiesViaFirebase;
    public function sendNotificationAdmin($title, $shortMessage, $arrAdmin, $link = null)
    {
        $avatar = Setting::where('setting_key', 'site_logo')->first()->plain_value;
        foreach ($arrAdmin as $admin) {
            Notification::create([
                'title' => $title,
                'short_message' => $shortMessage,
                'message' => $shortMessage,
                'avatar' => $avatar,
                'admin_id' => $admin->id,
            ]);
        }

        $deviceTokens = $arrAdmin->pluck('device_token')->filter()->toArray();
        if (!empty($deviceTokens)) {
            $this->sendFirebaseNotification($deviceTokens, null, $title, $shortMessage, $link);
        }
    }
}
