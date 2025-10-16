<?php

namespace App\Traits;

use App\Admin\Repositories\Setting\SettingRepositoryInterface;
use App\Api\V1\Repositories\Order\OrderRepositoryInterface;
use App\Api\V1\Repositories\Post\PostRepositoryInterface;

trait HasRepositoryFromApi
{
    protected function getSettingRepository()
    {
        return app(SettingRepositoryInterface::class);
    }

    protected function getOrderRepository()
    {
        return app(OrderRepositoryInterface::class);
    }

    protected function getPostRepository()
    {
        return app(PostRepositoryInterface::class);
    }
}
