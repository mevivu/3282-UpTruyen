<?php

use App\Enums\MaintenanceOrder\MaintenanceOrderPaymentMethod;
use App\Enums\Order\OrderStatus;
use App\Enums\Order\OrderType;
use App\Enums\Payment\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Người tạo đơn hàng (nhân viên)
            $table->foreignId('admin_id')->constrained('admins')->cascadeOnDelete();

            // Khách hàng
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();

            $table->enum('type', OrderType::getValues())->default(OrderType::BookVehicle->value)->comment('Loại đơn hàng: Đặt xe, Yêu cầu thiết kế');

            $table->text('design_requirements')->nullable()->comment('Yêu cầu thiết kế');

            // Thông tin xe
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->cascadeOnDelete();

            // Hoa hồng
            $table->double('commission')->default(0)->comment('Hoa hồng');

            // Thời gian giao xe
            $table->dateTime('delivery_time')->nullable()->comment('Thời gian giao xe');

            // Trạng thái duyệt
            $table->enum('status', OrderStatus::getValues())->default(OrderStatus::Pending->value)->comment('Trạng thái đơn hàng');

            // Lý do từ chối
            $table->text('rejection_reason')->nullable()->comment('Lý do từ chối');

            $table->string('code')->unique()->comment('Mã đơn hàng');
            $table->string('vehicle_box_id')->nullable();
            $table->double('total_amount')->default(0)->comment('Tổng tiền đơn hàng');

            $table->enum('payment_status', PaymentStatus::getValues())->default(PaymentStatus::UNPAID->value);
            $table->enum('payment_method', MaintenanceOrderPaymentMethod::getValues())->default(MaintenanceOrderPaymentMethod::Cash->value);
            $table->string('payment_proof')->nullable(); // ảnh chứng từ

            $table->timestamps();
            // Index
            $table->index(['customer_id', 'status']);
            $table->index('admin_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
