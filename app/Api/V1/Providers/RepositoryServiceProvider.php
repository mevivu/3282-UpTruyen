<?php

namespace App\Api\V1\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    protected $repositories = [
        'App\Api\V1\Repositories\Customer\CustomerRepositoryInterface' => 'App\Api\V1\Repositories\Customer\CustomerRepository',
        'App\Api\V1\Repositories\CustomerAddress\CustomerAddressRepositoryInterface' => 'App\Api\V1\Repositories\CustomerAddress\CustomerAddressRepository',
        'App\Api\V1\Repositories\Slider\SliderRepositoryInterface' => 'App\Api\V1\Repositories\Slider\SliderRepository',
        'App\Api\V1\Repositories\Slider\SliderItemRepositoryInterface' => 'App\Api\V1\Repositories\Slider\SliderItemRepository',
        'App\Api\V1\Repositories\Post\PostRepositoryInterface' => 'App\Api\V1\Repositories\Post\PostRepository',
        'App\Api\V1\Repositories\PostCategory\PostCategoryRepositoryInterface' => 'App\Api\V1\Repositories\PostCategory\PostCategoryRepository',
        'App\Api\V1\Repositories\AdminRestaurant\AdminRestaurantRepositoryInterface' => 'App\Api\V1\Repositories\AdminRestaurant\AdminRestaurantRepository',
        'App\Api\V1\Repositories\Notification\NotificationRepositoryInterface' => 'App\Api\V1\Repositories\Notification\NotificationRepository',
        'App\Api\V1\Repositories\VehicleType\VehicleTypeRepositoryInterface' => 'App\Api\V1\Repositories\VehicleType\VehicleTypeRepository',
        'App\Api\V1\Repositories\Vehicle\VehicleRepositoryInterface' => 'App\Api\V1\Repositories\Vehicle\VehicleRepository',
        'App\Api\V1\Repositories\ServiceRequest\ServiceRequestRepositoryInterface' => 'App\Api\V1\Repositories\ServiceRequest\ServiceRequestRepository',
        'App\Api\V1\Repositories\Service\ServiceRepositoryInterface' => 'App\Api\V1\Repositories\Service\ServiceRepository',
        'App\Api\V1\Repositories\Review\ReviewRepositoryInterface' => 'App\Api\V1\Repositories\Review\ReviewRepository',
    ];
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
        foreach ($this->repositories as $interface => $implement) {
            $this->app->singleton($interface, $implement);
        }
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
