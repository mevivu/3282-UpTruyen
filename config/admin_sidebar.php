<?php

$data = [
    [
        'title' => 'Dashboard',
        'routeName' => 'admin.dashboard',
        'icon' => '<i class="ti ti-home"></i>',
        'roles' => [],
        'permissions' => ['mevivuDev'],
        'sub' => []
    ],
    /* 
    [
        'title' => 'review_management',
        'routeName' => 'admin.review.index',
        'icon' => '<i class="ti ti-star"></i>',
        'roles' => [],
        'permissions' => ['viewReview'],
        'sub' => []
    ],
    [
        'title' => 'Tiêu chí đánh giá',
        'routeName' => null,
        'icon' => '<i class="ti ti-users"></i>',
        'roles' => [],
        'permissions' => [
            'viewEmployeeEvaluationCriteria',
        ],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.employee_evaluation_criteria.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createEmployeeEvaluationCriteria'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.employee_evaluation_criteria.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewEmployeeEvaluationCriteria'],
            ],
        ]
    ],
    [
        'title' => 'Công việc',
        'routeName' => null,
        'icon' => '<i class="ti ti-list"></i>',
        'roles' => [],
        'permissions' => ['viewOrderTask'],
        'sub' => [
            [
                'title' => 'list',
                'routeName' => 'admin.order_task.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewOrderTask'],
            ],
        ]
    ],
    [
        'title' => 'faq_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-help"></i>',
        'roles' => [],
        'permissions' => ['viewFaq'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.faq.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createFaq'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.faq.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewFaq'],
            ],
        ]
    ],
    [
        'title' => 'maintenance_order_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-tools"></i>',
        'roles' => [],
        'permissions' => ['viewMaintenanceOrder'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.maintenance_order.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createMaintenanceOrder'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.maintenance_order.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewMaintenanceOrder'],
            ],
        ]
    ],
    [
        'title' => 'order_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-shopping-cart"></i>',
        'roles' => [],
        'permissions' => ['viewOrder'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.order.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createOrder'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.order.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewOrder'],
            ],
        ]
    ],
    [
        'title' => 'repair_order_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-hammer"></i>',
        'roles' => [],
        'permissions' => ['viewRepairOrder'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.repair_order.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createRepairOrder'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.repair_order.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewRepairOrder'],
            ],
        ]
    ],
    [
        'title' => 'warranty_order_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-shield-check"></i>',
        'roles' => [],
        'permissions' => ['viewWarrantyOrder'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.warranty_order.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createWarrantyOrder'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.warranty_order.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewWarrantyOrder'],
            ],
        ]
    ],
    [
        'title' => 'assignment_history_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-user-shield"></i>',
        'roles' => [],
        'permissions' => ['viewAssignmentHistory'],
        'sub' => [
            [
                'title' => 'list',
                'routeName' => 'admin.assignment_history.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewAssignmentHistory'],
            ],
        ]
    ],
    [
        'title' => 'supplier_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-truck-delivery"></i>',
        'roles' => [],
        'permissions' => ['viewSupplier'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.supplier.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createSupplier'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.supplier.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewSupplier'],
            ]
        ]
    ],
    [
        'title' => 'unit_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-ruler"></i>',
        'roles' => [],
        'permissions' => ['viewUnit'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.unit.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createUnit'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.unit.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewUnit'],
            ]
        ]
    ],
    [
        'title' => 'material_category_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-category"></i>',
        'roles' => [],
        'permissions' => ['viewMaterialCategory'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.material_category.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createMaterialCategory'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.material_category.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewMaterialCategory'],
            ]
        ]
    ],
    [
        'title' => 'material_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-packages"></i>',
        'roles' => [],
        'permissions' => ['viewMaterial'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.material.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createMaterial'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.material.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewMaterial'],
            ],
            [
                'title' => 'Sắp hoặc hết hàng',
                'routeName' => 'admin.material.indexLowStockOrOutStock',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewMaterial'],
            ]
        ]
    ],
    [
        'title' => 'service_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-tools"></i>',
        'roles' => [],
        'permissions' => ['viewService'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.service.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createService'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.service.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewService'],
            ]
        ]
    ],
    [
        'title' => 'service_request_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-clipboard-text"></i>',
        'roles' => [],
        'permissions' => ['viewServiceRequest'],
        'sub' => [
            [
                'title' => 'list',
                'routeName' => 'admin.service_request.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewServiceRequest'],
            ]
        ]
    ],
    [
        'title' => 'material_transaction_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-arrows-exchange"></i>',
        'roles' => [],
        'permissions' => ['viewMaterialTransaction'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.material_transaction.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['viewMaterialTransaction'],
            ],
            [
                'title' => 'import_transaction',
                'routeName' => 'admin.material_transaction.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewMaterialTransaction'],
            ],
            [
                'title' => 'export_transaction',
                'routeName' => 'admin.material_transaction.export',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewMaterialTransaction'],
            ],
        ]
    ],
    [
        'title' => 'department_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-building"></i>',
        'roles' => [],
        'permissions' => [
            'viewDepartment',
        ],
        'sub' => [
            [
                'title' => 'list',
                'routeName' => 'admin.department.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewEmployee'],
            ],
        ]
    ],
    [
        'title' => 'employee_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-users"></i>',
        'roles' => [],
        'permissions' => [
            'viewEmployee',
        ],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.employee.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createNotification'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.employee.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewEmployee'],
            ],
        ]
    ],
    [
        'title' => 'notification_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-bell-ringing"></i>',
        'roles' => [],
        'permissions' => [
            'viewNotification',
        ],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.notification.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createNotification'],
            ],
            [
                'title' => 'customer',
                'routeName' => 'admin.notification.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewNotification'],
            ],
            [
                'title' => 'employee',
                'routeName' => 'admin.notification.indexEmployee',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewNotification'],
            ],
        ]
    ],
    [
        'title' => 'customer_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-user-dollar"></i>',
        'roles' => [],
        'permissions' => ['viewCustomer'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.customer.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createCustomer'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.customer.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewCustomer'],
            ],
            [
                'title' => 'customer_category_management',
                'routeName' => 'admin.customer_category.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewCustomerCategory'],
            ]
        ]
    ],
    [
        'title' => 'vehicle_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-truck"></i>',
        'roles' => [],
        'permissions' => ['viewVehicle'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.vehicle.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createVehicle'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.vehicle.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewVehicle'],
            ],
            [
                'title' => 'vehicle_type_management',
                'routeName' => 'admin.vehicle_type.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewVehicleType'],
            ]
        ]
    ],
    [
        'title' => 'brand_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-brand-toyota"></i>',
        'roles' => [],
        'permissions' => ['viewBrand'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.brand.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createBrand'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.brand.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewBrand'],
            ]
        ]
    ],
    */
    [
        'title' => 'post_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-mailbox"></i>',
        'roles' => [],
        'permissions' =>
        [
            'viewPost',
        ],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.post.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createPost'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.post.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewPost'],
            ],
        ]
    ],
    [
        'title' => 'post_category_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-article"></i>',
        'roles' => [],
        'permissions' =>
        [
            'viewPostCategory',
        ],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.post_category.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createPostCategory'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.post_category.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewPostCategory'],
            ]
        ]
    ],
    [
        'title' => 'novel_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-mailbox"></i>',
        'roles' => [],
        'permissions' =>
        [
            'viewNovel',
        ],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.novel.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createNovel'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.novel.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewNovel'],
            ],
        ]
    ],
    [
        'title' => 'novel_category_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-article"></i>',
        'roles' => [],
        'permissions' =>
        [
            'viewNovelCategory',
        ],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.novel_category.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createNovelCategory'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.novel_category.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewNovelCategory'],
            ]
        ]
    ],
    [
        'title' => 'slider_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-slideshow"></i>',
        'roles' => [],
        'permissions' => ['viewSlider'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.slider.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createSlider'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.slider.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewSlider'],
            ],
        ]
    ],
    [
        'title' => 'role_management',
        'routeName' => null,
        'icon' => '<i class="ti ti-user-check"></i>',
        'roles' => [],
        'permissions' => ['viewRole'],
        'sub' => [
            [
                'title' => 'add',
                'routeName' => 'admin.role.create',
                'icon' => '<i class="ti ti-plus"></i>',
                'roles' => [],
                'permissions' => ['createRole'],
            ],
            [
                'title' => 'list',
                'routeName' => 'admin.role.index',
                'icon' => '<i class="ti ti-list"></i>',
                'roles' => [],
                'permissions' => ['viewRole'],
            ]
        ]
    ],
    [
        'title' => 'setting',
        'routeName' => null,
        'icon' => '<i class="ti ti-settings"></i>',
        'roles' => [],
        'permissions' => ['settingGeneral'],
        'sub' => [
            [
                'title' => 'general',
                'routeName' => 'admin.setting.general',
                'icon' => '<i class="ti ti-tool"></i>',
                'roles' => [],
                'permissions' => ['settingGeneral'],
            ],
            [
                'title' => 'setting_web_admin',
                'routeName' => 'admin.setting.theme',
                'icon' => '<i class="ti ti-tool"></i>',
                'roles' => [],
                'permissions' => ['settingGeneral'],
            ],
        ]
    ],
];

return $data;
