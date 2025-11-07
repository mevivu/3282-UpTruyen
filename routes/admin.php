<?php

use Illuminate\Support\Facades\Route;

Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return "Cache cleared!";
});

Route::controller(App\Admin\Http\Controllers\Review\ReviewController::class)
    ->prefix('/reviews')
    ->as('review.')
    ->group(function () {
        Route::group(['middleware' => ['permission:viewReview', 'auth:admin']], function () {
            Route::get('/', 'index')->name('index');
        });
    });

Route::get('/', [App\Admin\Http\Controllers\Home\HomeController::class, 'index']);

Route::get('/emails', [App\Admin\Http\Controllers\Email\EmailController::class, 'index'])->name('email.index');
Route::get('/emails/{id}', [App\Admin\Http\Controllers\Email\EmailController::class, 'show'])->name('email.show');

// login
Route::controller(App\Admin\Http\Controllers\Auth\LoginController::class)
    ->middleware('guest:admin')
    ->prefix('/login')
    ->as('login.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'login')->name('post');
    });


Route::group(['middleware' => ['admin.auth.admin:admin']], function () {
    //ckfinder
    Route::prefix('/quan-ly-file')->as('ckfinder.')->group(function () {
        Route::any('/ket-noi', 'App\Http\Controllers\CustomCKFinderController@requestAction')
            ->name('connector');
        Route::any('/duyet', 'App\Http\Controllers\CustomCKFinderController@browserAction')
            ->name('browser');
    });


    //Notification
    Route::prefix('/notifications')->as('notification.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Notification\NotificationController::class)->group(function () {
            Route::group(['middleware' => ['permission:createNotification', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewNotification', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/employee', 'indexEmployee')->name('indexEmployee');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateNotification', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteNotification', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
                Route::post('/xu-ly-nhieu-ban-ghi', 'actionMultipleRecord')->name('multiple');
            });
            Route::get('/admin', 'getAllNotificationAdmin')->name('getAllNotificationAdmin');
            Route::get('/admin-view', 'getAllNotificationAdminView')->name('getAllNotificationAdminView');
            Route::post('/update-device-token', 'updateDeviceToken')->name('updateDeviceToken');
            Route::get('/read-all', 'readAllNotification')->name('readAllNotification');
            Route::get('/show/{id}', 'show')->name('show');
        });
    });
    
    /*
    Route::prefix('/employees')->as('employee.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Employee\EmployeeController::class)->group(function () {

            Route::group(['middleware' => ['permission:createEmployee', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewEmployee', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateEmployee', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteEmployee', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
            Route::get('/appraisal/{id}', 'appraisal')->name('appraisal');
            Route::post('/appraisal/{id}', 'saveAppraisal')->name('appraisal.save');
        });
    });

    Route::prefix('/customer-categories')->as('customer_category.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\CustomerCategory\CustomerCategoryController::class)->group(function () {

            Route::group(['middleware' => ['permission:createCustomerCategory', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewCustomerCategory', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateCustomerCategory', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteCustomerCategory', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    Route::prefix('/vehicle-types')->as('vehicle_type.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\VehicleType\VehicleTypeController::class)->group(function () {

            Route::group(['middleware' => ['permission:createVehicleType', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewVehicleType', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateVehicleType', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteVehicleType', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });
    Route::prefix('/vehicles')->as('vehicle.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Vehicle\VehicleController::class)->group(function () {

            Route::group(['middleware' => ['permission:createVehicle', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewVehicle', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateVehicle', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteVehicle', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });
    // Vehicle Boxes nested routes
    Route::prefix('/vehicle-boxes')->as('vehicle_box.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\VehicleBox\VehicleBoxController::class)->group(function () {
            Route::group(['middleware' => ['permission:viewVehicle', 'auth:admin']], function () {
                Route::get('/{vehicle_id}/add', 'create')->name('create');
            });
            Route::group(['middleware' => ['permission:createVehicle', 'auth:admin']], function () {
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:updateVehicle', 'auth:admin']], function () {
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::put('/edit', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteVehicle', 'auth:admin']], function () {
                Route::delete('/{vehicle_id}/delete/{id}', 'delete')->name('delete');
            });
        });
        Route::controller(App\Admin\Http\Controllers\VehicleBox\VehicleBoxImportController::class)->group(function () {
            Route::group(['middleware' => ['permission:viewVehicle', 'auth:admin']], function () {
                Route::get('/{vehicle_id}/template', 'downloadTemplate')->name('template');
            });
            Route::group(['middleware' => ['permission:createVehicle', 'auth:admin']], function () {
                Route::post('/{vehicle_id}/import', 'import')->name('import');
            });
        });
    });

    Route::prefix('/brands')->as('brand.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Brand\BrandController::class)->group(function () {

            Route::group(['middleware' => ['permission:createBrand', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewBrand', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateBrand', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteBrand', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Services
    Route::prefix('/services')->as('service.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Service\ServiceController::class)->group(function () {
            Route::group(['middleware' => ['permission:createService', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewService', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });
            Route::group(['middleware' => ['permission:updateService', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteService', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Service Requests
    Route::prefix('/service-requests')->as('service_request.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\ServiceRequest\ServiceRequestController::class)->group(function () {
            Route::group(['middleware' => ['permission:viewServiceRequest', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });
            Route::group(['middleware' => ['permission:updateServiceRequest', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteServiceRequest', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    Route::prefix('/departments')->as('department.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Department\DepartmentController::class)->group(function () {
            Route::group(['middleware' => ['permission:viewDepartment', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/show/{id}', 'show')->name('show');
            });
        });
    });

    //***** -- Customer -- ******* //
    Route::prefix('/customers')->as('customer.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Customer\CustomerController::class)->group(function () {

            Route::group(['middleware' => ['permission:createCustomer', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewCustomer', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/customers-list', 'getCustomers')->name('getCustomers'); // Lấy danh sách khách hàng trả về json
            });

            Route::group(['middleware' => ['permission:updateCustomer', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteCustomer', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });
    */

    //***** -- Module -- ******* //
    Route::prefix('/module')->as('module.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Module\ModuleController::class)->group(function () {
            Route::get('/add', 'create')->name('create');
            Route::get('/', 'index')->name('index');
            Route::get('/summary', 'summary')->name('summary');
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::put('/edit', 'update')->name('update');
            Route::post('/add', 'store')->name('store');
            Route::delete('/delete/{id}', 'delete')->name('delete');
        });
    });
    //***** -- Module -- ******* //

    //***** -- Permission -- ******* //
    Route::prefix('/permission')->as('permission.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Permission\PermissionController::class)->group(function () {
            Route::get('/add', 'create')->name('create');
            Route::get('/', 'index')->name('index');
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::put('/edit', 'update')->name('update');
            Route::post('/add', 'store')->name('store');
            Route::delete('/delete/{id}', 'delete')->name('delete');
        });
    });
    //***** -- Permission -- ******* //

    //***** -- Role -- ******* //
    Route::prefix('/role')->as('role.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Role\RoleController::class)->group(function () {

            Route::group(['middleware' => ['permission:createRole', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewRole', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateRole', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteRole', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });
    //***** -- Role -- ******* //



    //Post
    Route::prefix('/posts')->as('post.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Post\PostController::class)->group(function () {

            Route::group(['middleware' => ['permission:createPost', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewPost', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updatePost', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deletePost', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    //Post category
    Route::prefix('/posts-categories')->as('post_category.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\PostCategory\PostCategoryController::class)->group(function () {
            Route::group(['middleware' => ['permission:createPostCategory', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewPostCategory', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::post('/get-by-business', 'getPostCategoryByBusinessID')->name('getPostCategoryByBusinessID');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updatePostCategory', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deletePostCategory', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Novel
    Route::prefix('/novels')->as('novel.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Novel\NovelController::class)->group(function () {

            Route::group(['middleware' => ['permission:createNovel', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewNovel', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateNovel', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteNovel', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Novel Chapters
    Route::prefix('/novels-chapters/{id}')->as('novel_chapter.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\NovelChapter\NovelChapterController::class)->group(function () {

            Route::group(['middleware' => ['permission:createNovel', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewNovel', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{ids}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateNovel', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteNovel', 'auth:admin']], function () {
                Route::delete('/delete/{ids}', 'delete')->name('delete');
            });
        });
    });

    //Novel category
    Route::prefix('/novels-categories')->as('novel_category.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\NovelCategory\NovelCategoryController::class)->group(function () {
            Route::group(['middleware' => ['permission:createNovelCategory', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewNovelCategory', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::post('/get-by-business', 'getNovelCategoryByBusinessID')->name('getNovelCategoryByBusinessID');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateNovelCategory', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteNovelCategory', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    /*
    // FAQs
    Route::prefix('/faqs')->as('faq.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Faq\FaqController::class)->group(function () {
            Route::group(['middleware' => ['permission:createFaq', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewFaq', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });
            Route::group(['middleware' => ['permission:updateFaq', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteFaq', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });
    */
    
    //Settings
    Route::controller(App\Admin\Http\Controllers\Setting\SettingController::class)
        ->prefix('/settings')
        ->as('setting.')
        ->group(function () {
            Route::group(['middleware' => ['permission:settingGeneral', 'auth:admin']], function () {
                Route::get('/general', 'general')->name('general');
                Route::get('/theme', 'theme')->name('theme');
            });

            Route::get('/user-shopping', 'userShopping')->name('user_shopping');
            Route::put('/update', 'update')->name('update');
        });

    //sliders
    Route::prefix('/sliders')->as('slider.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Slider\SliderItemController::class)
            ->as('item.')
            ->group(function () {
                Route::get('/{slider_id}/item/them', 'create')->name('create');
                Route::get('/{slider_id}/item', 'index')->name('index');
                Route::get('/item/edit/{id}', 'edit')->name('edit');
                Route::put('/item/edit', 'update')->name('update');
                Route::post('/item/them', 'store')->name('store');
                Route::delete('/{slider_id}/item/delete/{id}', 'delete')->name('delete');
            });
        Route::controller(App\Admin\Http\Controllers\Slider\SliderController::class)->group(function () {
            Route::group(['middleware' => ['permission:createSlider', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewSlider', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateSlider', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteSlider', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    //admin
    Route::prefix('/admins')->as('admin.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Admin\AdminController::class)->group(function () {
            Route::group(['middleware' => ['permission:createAdmin', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewAdmin', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateAdmin', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteAdmin', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    Route::get('/dashboard', [App\Admin\Http\Controllers\Dashboard\DashboardController::class, 'index'])->name('dashboard');

    //auth
    Route::controller(App\Admin\Http\Controllers\Auth\ProfileController::class)
        ->prefix('/profile')
        ->as('profile.')
        ->group(function () {
            Route::group(['middleware' => ['permission:editPersonalInfo', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
            });
            Route::put('/', 'update')->name('update');
        });

    Route::controller(App\Admin\Http\Controllers\Auth\ChangePasswordController::class)
        ->prefix('/password')
        ->as('password.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/', 'update')->name('update');
        });
    Route::prefix('/search')->as('search.')->group(function () {
        Route::prefix('/select')->as('select.')->group(function () {
            Route::get('/brand', [App\Admin\Http\Controllers\Brand\BrandSearchSelectController::class, 'selectSearch'])->name('brand');
            Route::get('/vehicle-type', [App\Admin\Http\Controllers\VehicleType\VehicleTypeSearchSelectController::class, 'selectSearch'])->name('vehicleType');
            Route::get('/department', [App\Admin\Http\Controllers\Department\DepartmentSearchSelectController::class, 'selectSearch'])->name('department');
            Route::get('/material', [App\Admin\Http\Controllers\Material\MaterialSearchSelectController::class, 'selectSearch'])->name('material');
            Route::get('/customer-category', [App\Admin\Http\Controllers\CustomerCategory\CustomerCategorySearchSelectController::class, 'selectSearch'])->name('customer_category');
            Route::get('/customer', [App\Admin\Http\Controllers\Customer\CustomerSearchSelectController::class, 'selectSearch'])->name('customer');
            Route::get('/customer-order', [App\Admin\Http\Controllers\Customer\CustomerOrderSearchSelectController::class, 'selectSearch'])->name('customerOrder');
            Route::get('/customer-notification', [App\Admin\Http\Controllers\Customer\CustomerSearchSelectController::class, 'selectSearch'])->name('customerNotification');
            Route::get('/employee', [App\Admin\Http\Controllers\Employee\EmployeeSearchSelectController::class, 'selectSearch'])->name('employee');

            Route::get('/production', [App\Admin\Http\Controllers\Employee\ProductionSearchSelectController::class, 'selectSearch'])->name('production');
            Route::get('/accountant', [App\Admin\Http\Controllers\Employee\AccountingSearchSelectController::class, 'selectSearch'])->name('accountant');
            Route::get('/warehouse', [App\Admin\Http\Controllers\Employee\WarehouseSearchSelectController::class, 'selectSearch'])->name('warehouse');
            Route::get('/procurement', [App\Admin\Http\Controllers\Employee\ProcurementSearchSelectController::class, 'selectSearch'])->name('procurement');
            Route::get('/business', [App\Admin\Http\Controllers\Employee\BusinessSearchSelectController::class, 'selectSearch'])->name('business');
        });
        Route::get('/render-material', [App\Admin\Http\Controllers\Material\MaterialTransactionController::class, 'searchRenderMaterial'])->name('render_material');
    });
    Route::post('/logout', [App\Admin\Http\Controllers\Auth\LogoutController::class, 'logout'])->name('logout');

    // Supplier routes
    Route::prefix('/suppliers')->as('supplier.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Supplier\SupplierController::class)->group(function () {

            Route::group(['middleware' => ['permission:createSupplier', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewSupplier', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateSupplier', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteSupplier', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Unit routes
    Route::prefix('/units')->as('unit.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Unit\UnitController::class)->group(function () {

            Route::group(['middleware' => ['permission:createUnit', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewUnit', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateUnit', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteUnit', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Material Category routes
    Route::prefix('/material-categories')->as('material_category.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\MaterialCategory\MaterialCategoryController::class)->group(function () {

            Route::group(['middleware' => ['permission:createMaterialCategory', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewMaterialCategory', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateMaterialCategory', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteMaterialCategory', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Materials routes
    Route::prefix('/materials')->as('material.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Material\MaterialController::class)->group(function () {
            Route::group(['middleware' => ['permission:createMaterial', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewMaterial', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
                Route::get('/low-stock-or-out-stock', 'indexLowStockOrOutStock')->name('indexLowStockOrOutStock');
                Route::get('/edit/{id}', 'edit')->name('edit');
            });

            Route::group(['middleware' => ['permission:updateMaterial', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteMaterial', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Material Transactions routes
    Route::prefix('/material-transactions')->as('material_transaction.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Material\MaterialTransactionController::class)->group(function () {
            Route::group(['middleware' => ['permission:createMaterialTransaction', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewMaterialTransaction', 'auth:admin']], function () {
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/', 'index')->name('index');
                Route::get('/export', 'export')->name('export');
            });
            Route::group(['middleware' => ['permission:updateMaterialTransaction', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteMaterialTransaction', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
            Route::get('/add-material', 'addMaterial')->name('add_material');
            Route::get('/calculate-total-before-save', 'calculateTotalBeforeSave')->name('calculate_total_before_save');
            Route::delete('/delete-item-material/{id?}', 'deleteItemMaterial')->name('delete_item_material');
        });
    });
    // Maintenance Orders routes
    Route::prefix('/maintenance-orders')->as('maintenance_order.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\MaintenanceOrder\MaintenanceOrderController::class)->group(function () {
            Route::group(['middleware' => ['permission:createMaintenanceOrder', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
                Route::get('/add-by-service-request/{serviceRequestId}', 'createByServiceRequest')->name('createByServiceRequest');
            });
            Route::group(['middleware' => ['permission:viewMaintenanceOrder', 'auth:admin']], function () {
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/', 'index')->name('index');
            });
            Route::group(['middleware' => ['permission:updateMaintenanceOrder', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteMaintenanceOrder', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
            Route::get('/get-service-by-vehicle-id/{vehicleId}/{type}', 'getServiceByVehicleIdAndType')->name('get_service_by_vehicle_id_and_type');
            Route::get('/get-vehicle-by-customer-id/{customerId}', 'getVehicleByCustomerId')->name('get_vehicle_by_customer_id');
            Route::get('/get-material-by-service-id/{serviceId}', 'getMaterialByServiceId')->name('get_material_by_service_id');
        });
    });

    // Order Tasks routes
    Route::prefix('/order-tasks')->as('order_task.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\OrderTask\OrderTaskController::class)->group(function () {
            Route::group(['middleware' => ['permission:createOrderTask', 'auth:admin']], function () {
                Route::post('/add', 'store')->name('store');
            });

            Route::group(['middleware' => ['permission:viewOrderTask', 'auth:admin']], function () {
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/', 'index')->name('index');
            });

            Route::group(['middleware' => ['permission:updateOrderTask', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });

            Route::group(['middleware' => ['permission:deleteOrderTask', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });

    // Orders routes
    Route::prefix('/orders')->as('order.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\Order\OrderController::class)->group(function () {
            Route::group(['middleware' => ['permission:createOrder', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewOrder', 'auth:admin']], function () {
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/', 'index')->name('index');
            });
            Route::group(['middleware' => ['permission:updateOrder', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
                Route::get('/resend-request/{id}', 'sendRequest')->name('sendRequest');
                Route::post('/assign', 'assign')->name('assign');
            });
            Route::group(['middleware' => ['permission:deleteOrder', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
            Route::get('/get-vehicle-by-customer-id/{customerId}', 'getVehicleByCustomerId')->name('get_vehicle_by_customer_id');
            Route::get('/get-vehicle-boxes-by-vehicle-id/{vehicleId}', 'getVehicleBoxesByVehicleId')->name('get_vehicle_boxes_by_vehicle_id');
        });
    });

    // Repair Orders routes
    Route::prefix('/repair-orders')->as('repair_order.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\RepairOrder\RepairOrderController::class)->group(function () {
            Route::group(['middleware' => ['permission:createRepairOrder', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
                Route::get('/add-by-service-request/{serviceRequestId}', 'createByServiceRequest')->name('createByServiceRequest');
            });
            Route::group(['middleware' => ['permission:viewRepairOrder', 'auth:admin']], function () {
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/', 'index')->name('index');
            });
            Route::group(['middleware' => ['permission:updateRepairOrder', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteRepairOrder', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
            Route::get('/get-service-by-vehicle-id/{vehicleId}/{type}', 'getServiceByVehicleIdAndType')->name('get_service_by_vehicle_id_and_type');
            Route::get('/get-vehicle-by-customer-id/{customerId}', 'getVehicleByCustomerId')->name('get_vehicle_by_customer_id');
            Route::get('/get-material-by-service-id/{serviceId}', 'getMaterialByServiceId')->name('get_material_by_service_id');
        });
    });

    // Warranty Orders routes
    Route::prefix('/warranty-orders')->as('warranty_order.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\WarrantyOrder\WarrantyOrderController::class)->group(function () {
            Route::group(['middleware' => ['permission:createWarrantyOrder', 'auth:admin']], function () {
                Route::get('/add', 'create')->name('create');
                Route::post('/add', 'store')->name('store');
                Route::get('/add-by-service-request/{serviceRequestId}', 'createByServiceRequest')->name('createByServiceRequest');
            });
            Route::group(['middleware' => ['permission:viewWarrantyOrder', 'auth:admin']], function () {
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/', 'index')->name('index');
            });
            Route::group(['middleware' => ['permission:updateWarrantyOrder', 'auth:admin']], function () {
                Route::put('/edit', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteWarrantyOrder', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
            Route::get('/get-service-by-vehicle-id/{vehicleId}/{type}', 'getServiceByVehicleIdAndType')->name('get_service_by_vehicle_id_and_type');
            Route::get('/get-vehicle-by-customer-id/{customerId}', 'getVehicleByCustomerId')->name('get_vehicle_by_customer_id');
            Route::get('/get-material-by-service-id/{serviceId}', 'getMaterialByServiceId')->name('get_material_by_service_id');
        });
    });

    // Assignment History (index-only)
    Route::prefix('/assignment-histories')->as('assignment_history.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\AssignmentHistory\AssignmentHistoryController::class)->group(function () {
            Route::group(['middleware' => ['permission:viewCustomer', 'auth:admin']], function () {
                Route::get('/', 'index')->name('index');
            });
        });
    });

    // Employee Evaluation Criteria routes
    Route::prefix('/employee-evaluation-criteria')->as('employee_evaluation_criteria.')->group(function () {
        Route::controller(App\Admin\Http\Controllers\EmployeeEvaluationCriteria\EmployeeEvaluationCriteriaController::class)->group(function () {
            Route::group(['middleware' => ['permission:createEmployeeEvaluationCriteria', 'auth:admin']], function () {
                Route::get('/create', 'create')->name('create');
                Route::post('/create', 'store')->name('store');
            });
            Route::group(['middleware' => ['permission:viewEmployeeEvaluationCriteria', 'auth:admin']], function () {
                Route::get('/edit/{id}', 'edit')->name('edit');
                Route::get('/', 'index')->name('index');
            });
            Route::group(['middleware' => ['permission:updateEmployeeEvaluationCriteria', 'auth:admin']], function () {
                Route::put('/edit/{id}', 'update')->name('update');
            });
            Route::group(['middleware' => ['permission:deleteEmployeeEvaluationCriteria', 'auth:admin']], function () {
                Route::delete('/delete/{id}', 'delete')->name('delete');
            });
        });
    });
});

Route::prefix('/search')->as('search.')->group(function () {
    Route::prefix('/select')->as('select.')->group(function () {
        Route::get('/province', [App\Admin\Http\Controllers\Province\ProvinceSearchSelectController::class, 'selectSearch'])->name('province');
        Route::get('/ward', [App\Admin\Http\Controllers\Ward\WardSearchSelectController::class, 'selectSearch'])->name('ward');
    });
});
