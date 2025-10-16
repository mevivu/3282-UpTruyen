<?php

use App\Enums\PostCategory\PostCategoryStatus;
use App\Enums\Module\ModuleStatus;
use App\Enums\Setting\SettingGroup;
use App\Enums\Slider\SliderStatus;
use App\Enums\User\{UserGender};
use App\Enums\Business\{BusinessService, BusinessPaymentPurpose};
use App\Enums\Employee\{EmployeeType, EmployeeGender, EmployeePaymentPurpose, EmployeeStatus, EmployeeAcceptingOrders, DriverLicenseType};
use App\Enums\Order\{OrderStatus, OrderType};
use App\Enums\Customer\{CustomerCategory, CustomerGender, CustomerPaymentPurpose, CustomerStatus};
use App\Enums\Admin\AdminGender;
use App\Enums\Admin\AdminStatus;
use App\Enums\Admin\Gender;
use App\Enums\DefaultActiveStatus;
use App\Enums\DefaultStatus;
use App\Enums\FeaturedStatus;
use App\Enums\MaintenanceOrder\MaintenanceOrderPaymentMethod;
use App\Enums\MaintenanceOrder\MaintenanceOrderStatus;
use App\Enums\Material\MaterialTransactionType;
use App\Enums\Notification\NotificationStatus;
use App\Enums\Notification\NotificationTarget;
use App\Enums\Notification\NotificationType;
use App\Enums\Payment\{PaymentMethod, PaymentStatus};
use App\Enums\PriorityStatus;
use App\Enums\Restaurant\DayOfWeek;
use App\Enums\Restaurant\RestaurantStatus;
use App\Enums\ReviewTemplate\ReviewTemplate;
use App\Enums\Service\ServiceType;
use App\Enums\ServiceRequest\ServiceRequestStatus;
use App\Enums\TaskStatus;
use App\Enums\Vehicle\FuelType;
use App\Enums\Vehicle\Transmission;

return [
    TaskStatus::class => [
        TaskStatus::NotProcessed->value => 'Chưa xử lý',
        TaskStatus::Processing->value => 'Đang xử lý',
        TaskStatus::Completed->value => 'Đã hoàn thành',
    ],
    OrderType::class => [
        OrderType::BookVehicle->value => 'Đặt xe',
        OrderType::DesignRequest->value => 'Yêu cầu thiết kế',
    ],
    MaterialTransactionType::class => [
        MaterialTransactionType::Import->value => 'Nhập',
        MaterialTransactionType::Export->value => 'Xuất',
    ],
    MaintenanceOrderPaymentMethod::class => [
        MaintenanceOrderPaymentMethod::Cash->value => 'Tiền mặt',
        MaintenanceOrderPaymentMethod::BankTransfer->value => 'Chuyển khoản',
    ],
    MaintenanceOrderStatus::class => [
        MaintenanceOrderStatus::Pending->value => 'Chưa xử lý',
        MaintenanceOrderStatus::ProductionDone->value => 'Bộ phận sản xuất đã xử lý',
        MaintenanceOrderStatus::AccountingDone->value => 'Bộ phận kế toán đã xử lý',
    ],
    NotificationType::class => [
        NotificationType::All->value => 'Tất cả',
        NotificationType::One->value => 'Một vài người cụ thể',
    ],
    NotificationStatus::class => [
        NotificationStatus::READ->value => 'Đã đọc',
        NotificationStatus::NOT_READ->value => 'Chưa đọc',
    ],
    NotificationTarget::class => [
        NotificationTarget::Employee->value => 'Nhân viên',
        NotificationTarget::Customer->value => 'Khách hàng',
    ],
    ReviewTemplate::class => [
        ReviewTemplate::Restaurant->value => 'Đánh giá nhà hàng',
        ReviewTemplate::Employee->value => 'Đánh giá nhân viên',
        ReviewTemplate::Business->value => 'Đánh giá doanh nghiệp',
    ],
    AdminStatus::class => [
        AdminStatus::Pending->value => 'Chưa duyệt',
        AdminStatus::Approved->value => 'Đã duyệt',
        AdminStatus::Paused->value => 'Tạm ngưng',
    ],
    DayOfWeek::class => [
        DayOfWeek::Monday->value => 'Thứ Hai',
        DayOfWeek::Tuesday->value => 'Thứ Ba',
        DayOfWeek::Wednesday->value => 'Thứ Tư',
        DayOfWeek::Thursday->value => 'Thứ Năm',
        DayOfWeek::Friday->value => 'Thứ Sáu',
        DayOfWeek::Saturday->value => 'Thứ Bảy',
        DayOfWeek::Sunday->value => 'Chủ Nhật',
    ],
    RestaurantStatus::class => [
        RestaurantStatus::Open->value => 'Mở cửa',
        RestaurantStatus::Closed->value => 'Đóng cửa',
        RestaurantStatus::Paused->value => 'Tạm ngưng',
    ],
    PriorityStatus::class => [
        PriorityStatus::Priority->value => 'Ưu tiên',
        PriorityStatus::NotPriority->value => 'Không ưu tiên'
    ],
    DefaultStatus::class => array(
        DefaultStatus::Pending->value => 'Chưa xử lý',
        DefaultStatus::Approved->value => 'Đã xử lý',
        DefaultStatus::Rejected->value => 'Đã hủy',
    ),
    DefaultActiveStatus::class => [
        DefaultActiveStatus::Active->value => 'Có',
        DefaultActiveStatus::UnActive->value => 'Không',
    ],
    FeaturedStatus::class => [
        FeaturedStatus::Featured->value => 'Nổi bật',
        FeaturedStatus::Featureless->value => 'Không nổi bật'
    ],
    AdminGender::class => [
        AdminGender::Male => 'Nam',
        AdminGender::Female => 'Nữ',
        AdminGender::Other => 'Khác',
    ],
    UserGender::class => [
        UserGender::Male => 'Nam',
        UserGender::Female => 'Nữ',
        UserGender::Other => 'Khác',
    ],
    Gender::class => [
        Gender::Male->value => 'Nam',
        Gender::Female->value => 'Nữ',
        Gender::Other->value => 'Khác',
    ],
    SliderStatus::class => [
        SliderStatus::Active => 'Hoạt động',
        SliderStatus::Inactive => 'Ngưng hoạt động'
    ],
    SettingGroup::class => [
        SettingGroup::General => 'Chung',
        SettingGroup::UserDiscount => 'Chiếc khấu mua hàng theo cấp TV',
        SettingGroup::UserUpgrade => 'SL SP nâng cấp TV',
    ],
    PostCategoryStatus::class => [
        PostCategoryStatus::Published => 'Đã xuất bản',
        PostCategoryStatus::Draft => 'Bản nháp'
    ],
    ModuleStatus::class => [
        ModuleStatus::ChuaXong => 'Chưa xong',
        ModuleStatus::DaXong => 'Đã xong',
        ModuleStatus::DaDuyet => 'Đã duyệt'
    ],
    //BỔ SUNG KHI THÊM DỊCH VỤ MỚI
    BusinessService::class => [
        BusinessService::BikeDriver => 'Tài xế lái hộ xe máy',
        BusinessService::CarDriver => 'Tài xế lái hộ ô tô',
    ],
    BusinessPaymentPurpose::class => [
        BusinessPaymentPurpose::BusinessWalletDeposit => 'Nạp tiền vào ví doanh nghiệp',
        BusinessPaymentPurpose::BusinessWalletWithdrawal => 'Rút tiền từ ví doanh nghiệp',
    ],
    EmployeeType::class => [
        EmployeeType::Sale => 'Nhân viên bán hàng',
        EmployeeType::Business => 'Nhân viên kinh doanh',
        EmployeeType::Production => 'Nhân viên sản xuất',
        EmployeeType::Warehouse => 'Nhân viên kho',
        EmployeeType::RAndD => 'Nhân viên R & D',
        EmployeeType::Accounting => 'Nhân viên kế toán',
    ],
    AdminGender::class => [
        AdminGender::Other => 'Chưa xác định',
        AdminGender::Male => 'Nam',
        AdminGender::Female => 'Nữ'
    ],
    EmployeeGender::class => [
        EmployeeGender::Other => 'Chưa xác định',
        EmployeeGender::Male => 'Nam',
        EmployeeGender::Female => 'Nữ'
    ],
    EmployeeStatus::class => [
        EmployeeStatus::NotApproved => 'Chưa duyệt',
        EmployeeStatus::Approved => 'Đã duyệt',
        EmployeeStatus::Suspended => 'Tạm ngưng'
    ],
    EmployeeAcceptingOrders::class => [
        EmployeeAcceptingOrders::Off => 'Không nhận đơn mới',
        EmployeeAcceptingOrders::On => 'Nhận đơn mới'
    ],
    EmployeePaymentPurpose::class => [
        EmployeePaymentPurpose::EmployeeWalletDeposit => 'Nạp tiền vào ví nhân viên',
        EmployeePaymentPurpose::EmployeeWalletWithdrawal => 'Rút tiền từ ví nhân viên',
        EmployeePaymentPurpose::Other => 'Lý do khác',
        EmployeePaymentPurpose::OrderConfirmPayment => 'Nhận đơn hàng',
        EmployeePaymentPurpose::OrderPaymentReturn => 'Hoàn tiền do khách hủy đơn'
    ],
    DriverLicenseType::class => [
        DriverLicenseType::A1 => 'Hạng A1',
        DriverLicenseType::A2 => 'Hạng A2',
        DriverLicenseType::A3 => 'Hạng A3',
        DriverLicenseType::A4 => 'Hạng A4',
        DriverLicenseType::B1 => 'Hạng B1',
        DriverLicenseType::B2 => 'Hạng B2',
        DriverLicenseType::C => 'Hạng C',
        DriverLicenseType::D => 'Hạng D',
        DriverLicenseType::E => 'Hạng E',
        DriverLicenseType::F => 'Hạng F',
    ],
    CustomerGender::class => [
        CustomerGender::Other => 'Chưa xác định',
        CustomerGender::Male => 'Nam',
        CustomerGender::Female => 'Nữ'
    ],
    CustomerCategory::class => [
        CustomerCategory::Potential => 'Tiềm năng',
        CustomerCategory::VehicleBuyer => 'Người mua xe'
    ],
    FuelType::class => [
        FuelType::Diesel->value => 'Dầu',
        FuelType::Gasoline->value => 'Xăng',
        FuelType::Electric->value => 'Điện',
        FuelType::Hybrid->value => 'Hybrid',
    ],
    Transmission::class => [
        Transmission::Automatic->value => 'Số tự động',
        Transmission::Manual->value => 'Số sàn',
        Transmission::CTV->value => 'CTV',
    ],
    CustomerPaymentPurpose::class => [
        CustomerPaymentPurpose::OrderPayment => 'Thanh toán cho đơn hàng'
    ],
    OrderStatus::class => [
        OrderStatus::Pending->value => 'Chưa xử lý',
        OrderStatus::Completed->value => 'Đã hoàn thành',
        OrderStatus::Rejected->value => 'Đã hủy',
        OrderStatus::Processing->value => 'Đang xử lý',
    ],
    PaymentMethod::class => [
        PaymentMethod::COD->value => 'Tiền mặt',
        PaymentMethod::BankTransfer->value => 'Chuyển khoản'
    ],
    PaymentStatus::class => [
        PaymentStatus::PAID->value => 'Đã thanh toán',
        PaymentStatus::UNPAID->value => 'Chưa thanh toán',
    ],
    CustomerStatus::class => [
        CustomerStatus::FirstApproach->value => 'Tiếp cận lần đầu',
        CustomerStatus::QuotationSent->value => 'Gửi báo giá',
        CustomerStatus::CarViewed->value => 'Xem xe',
    ],
    ServiceType::class => [
        ServiceType::Repair->value => 'Sửa chữa',
        ServiceType::Warranty->value => 'Bảo hành',
        ServiceType::Maintenance->value => 'Bảo dưỡng',
    ],
    ServiceRequestStatus::class => [
        ServiceRequestStatus::Pending->value => 'Chưa xử lý',
        ServiceRequestStatus::Approved->value => 'Đã duyệt',
        ServiceRequestStatus::Completed->value => 'Đã hoàn thành',
        ServiceRequestStatus::Rejected->value => 'Đã hủy',
    ],
];
