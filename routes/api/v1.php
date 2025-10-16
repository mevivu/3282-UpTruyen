<?php

use Illuminate\Support\Facades\Route;

//post category
Route::controller(App\Api\V1\Http\Controllers\PostCategory\PostCategoryController::class)
    ->prefix('/posts-categories')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/show/{id}', 'show')->name('show');
    });

//review
Route::controller(App\Api\V1\Http\Controllers\Review\ReviewController::class)
    ->prefix('/reviews')
    ->group(function () {
        Route::middleware('auth:customer')->group(function () {
            Route::post('/', 'store')->name('store');
        });
    });

//posts
Route::controller(App\Api\V1\Http\Controllers\Post\PostController::class)
    ->prefix('/posts')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/get-all', 'getAllByBusiness')->name('getAllByBusiness');
        Route::get('/promotion', 'promotion')->name('promotion');
        Route::get('/featured', 'featured')->name('featured');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/related/{id}', 'related')->name('related');
    });

//notification
Route::controller(App\Api\V1\Http\Controllers\Notification\NotificationController::class)
    ->middleware('auth:customer')
    ->prefix('/notifications')
    ->group(function () {
        Route::post('/update-device-token', 'updateDeviceToken')->name('update_device_token');
        Route::get('/', 'getNotifications')->name('getNotifications');
        Route::get('/show/{id}', 'detail')->name('detail');
        Route::get('/read-all', 'updateAllStatusRead')->name('updateAllStatusRead');
        Route::delete('/delete/{id}', 'delete')->name('delete');
        Route::delete('/delete-all', 'deleteAll')->name('deleteAll');
    });

//notification
Route::controller(App\Api\V1\Http\Controllers\Notification\NotificationController::class)
    ->prefix('/base-notifications')
    ->group(function () {
        Route::get('/', 'getNotificationFake')->name('getNotificationFake');
    });

Route::controller(App\Api\V1\Http\Controllers\Home\HomeController::class)
    ->prefix('/')
    ->group(function () {
        Route::get('/home', 'customerHome')->name('customerHome');
    });

//vehicle types
Route::controller(App\Api\V1\Http\Controllers\VehicleType\VehicleTypeController::class)
    ->prefix('/vehicle-types')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/show/{id}', 'show')->name('show');
    });

//vehicles
Route::controller(App\Api\V1\Http\Controllers\Vehicle\VehicleController::class)
    ->prefix('/vehicles')
    ->group(function () {
        Route::group(['middleware' => 'auth:customer'], function () {
            Route::get('/', 'myVehicles')->name('myVehicles');
        });
        Route::get('/show/{id}', 'show')->name('show');
    });

//service requests
Route::controller(App\Api\V1\Http\Controllers\ServiceRequest\ServiceRequestController::class)
    ->prefix('/service-requests')
    ->group(function () {
        Route::group(['middleware' => 'auth:customer'], function () {
            Route::prefix('/warranty')->group(function () {
                Route::post('/', 'storeWarranty')->name('storeWarranty');
            });
            Route::prefix('/repair')->group(function () {
                Route::post('/', 'storeRepair')->name('storeRepair');
            });
            Route::prefix('/maintenance')->group(function () {
                Route::post('/', 'storeMaintenance')->name('storeMaintenance');
            });
            Route::get('/', 'myServiceRequests')->name('myServiceRequests');
            Route::get('/cancel/{id}', 'cancel')->name('cancel');
            Route::get('/show/{id}', 'show')->name('show');
        });
    });

//service of vihicle
Route::controller(App\Api\V1\Http\Controllers\Service\ServiceController::class)
    ->prefix('/services')
    ->group(function () {
        Route::get('/', 'index')->name('index');
    });

//customer
Route::controller(App\Api\V1\Http\Controllers\Customer\CustomerController::class)
    ->prefix('/customers')
    ->as('customer.')
    ->group(function () {
        Route::group(['middleware' => 'auth:customer'], function () {
            Route::get('/my_account_info', 'my_account_info')->name('my_account_info');
            Route::put('/update', 'update')->name('update');
            Route::put('/update-password', 'updatePassword')->name('update_password');
            Route::post('/logout', 'logout')->name('logout');
            Route::post('/reset-password', 'resetPassword')->name('resetPassword');
            Route::post('/reset-password-update', 'resetPasswordUpdate')->name('resetPasswordUpdate');
        });
        Route::post('/register', 'register')->name('register');
        Route::post('/login', 'login')->name('login');
        Route::post('/verify', 'verify')->name('verify');
        Route::post('/resend-otp', 'resendOTP')->name('resendOTP');
        Route::post('/refresh-token', 'refresh')->name('refresh');
    });


Route::fallback(function () {
    return response()->json([
        'status' => 404,
        'message' => __('fail')
    ], 404);
});
