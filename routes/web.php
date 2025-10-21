<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::controller(App\Http\Controllers\User\Home\HomeController::class)
    ->prefix('/')
    ->as('home.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/category', 'category')->name('category');
        Route::get('/story', 'story')->name('story');
        Route::get('/story/chapter', 'chapter')->name('story.chapter');
    });

// employee-reset-password
Route::controller(App\Http\Controllers\Employee\ResetPasswordController::class)
    ->prefix('/employee-reset-password')
    ->as('employee.password.reset.')
    ->group(function () {
        Route::get('/edit', 'edit')->name('edit')->middleware('signed');
        Route::put('/update', 'update')->name('update');
        Route::get('/success', 'success')->name('success');
    });

// customer-reset-password
Route::controller(App\Http\Controllers\Customer\ResetPasswordController::class)
    ->prefix('/customer-reset-password')
    ->as('customer.password.reset.')
    ->group(function () {
        Route::get('/edit', 'edit')->name('edit')->middleware('signed');
        Route::put('/update', 'update')->name('update');
        Route::get('/success', 'success')->name('success');
    });

// admin-reset-password
Route::controller(App\Admin\Http\Controllers\Auth\LoginController::class)
    ->prefix('/admin-reset-password')
    ->as('admin.password.reset.')
    ->group(function () {
        Route::post('/', 'resetPassword')->name('resetPassword');
    });

Route::controller(App\Http\Controllers\Admin\ResetPasswordController::class)
    ->prefix('/admin-reset-password')
    ->as('admin.password.reset.')
    ->group(function () {
        Route::get('/edit', 'edit')->name('edit')->middleware('signed');
        Route::put('/update', 'update')->name('update');
        Route::get('/success', 'success')->name('success');
    });


Route::get('/auth/google', [App\Admin\Http\Controllers\Email\EmailController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/callback', [App\Admin\Http\Controllers\Email\EmailController::class, 'handleGoogleCallback'])->name('auth.callback');
