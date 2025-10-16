<?php

namespace App\Api\V1\Providers;

use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    protected $services = [
        'App\Api\V1\Services\Customer\CustomerServiceInterface' => 'App\Api\V1\Services\Customer\CustomerService',
        'App\Api\V1\Services\CustomerAddress\CustomerAddressServiceInterface' => 'App\Api\V1\Services\CustomerAddress\CustomerAddressService',
        'App\Api\V1\Services\User\UserServiceInterface' => 'App\Api\V1\Services\User\UserService',
        'App\Api\V1\Services\Auth\AuthServiceInterface' => 'App\Api\V1\Services\Auth\AuthService',
        'App\Api\V1\Services\AdminRestaurant\AdminRestaurantServiceInterface' => 'App\Api\V1\Services\AdminRestaurant\AdminRestaurantService',
        'App\Api\V1\Services\ServiceRequest\ServiceRequestServiceInterface' => 'App\Api\V1\Services\ServiceRequest\ServiceRequestService',
        'App\Api\V1\Services\Review\ReviewServiceInterface' => 'App\Api\V1\Services\Review\ReviewService',
    ];
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
        foreach ($this->services as $interface => $implement) {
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
