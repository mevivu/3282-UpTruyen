<?php

namespace App\Admin\Traits;

use App\Models\Order;
use Illuminate\Support\Str;

trait Setup
{
    public static function generateOrderCode()
    {
        $day   = now()->format('d'); // ngày hiện tại
        $month = now()->format('m'); // tháng hiện tại

        // đếm số đơn trong ngày hiện tại
        $count = Order::whereDate('created_at', now())->count() + 1;

        // padding 2 số (01, 02, 03...)
        $orderNumber = str_pad($count, 2, '0', STR_PAD_LEFT);

        return "{$day}-{$orderNumber}/{$month}TP";
    }

    public function uniqidReal($lenght = 13)
    {
        // uniqid gives 13 chars, but you could adjust it to your needs.
        return uniqid_real($lenght);
    }

    public function createCodeUser()
    {
        return 'U' . $this->uniqidReal(5) . time();
    }

    public function createCodeMaterialTransaction()
    {
        return 'MT' . $this->uniqidReal(5) . time();
    }

    public function folderUploadFileForUser($path = '/')
    {
        $path = $path == '/' ? '/' : '/' . Str::finish($path, '/');

        return 'users/' . auth()->user()->id . $path;
    }

    public function generateTokenGetPassword()
    {
        return (string) Str::uuid() . '-' . time();
    }
}
