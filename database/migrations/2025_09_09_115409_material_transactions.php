<?php

use App\Enums\DefaultStatus;
use App\Enums\MaintenanceOrder\MaintenanceOrderPaymentMethod;
use App\Enums\Payment\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('material_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id')->nullable()->comment('Nhà cung cấp khi nhập');
            $table->unsignedBigInteger('customer_id')->nullable()->comment('Khách hàng khi xuất');
            $table->enum('type', ['import', 'export']); // nhập hoặc xuất
            $table->enum('status', DefaultStatus::getValues())->default('pending'); // Trạng thái giao dịch
            $table->unsignedBigInteger('created_by')->nullable(); // Người lập phiếu
            $table->unsignedBigInteger('approved_by')->nullable(); // Người duyệt
            $table->text('note')->nullable();
            $table->double('total')->default(0);

            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('set null');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('admins')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('admins')->onDelete('set null');

            $table->enum('payment_method', MaintenanceOrderPaymentMethod::getValues())->default(MaintenanceOrderPaymentMethod::Cash->value);
            $table->string('payment_proof')->nullable(); // ảnh chứng từ

            $table->enum('payment_status', PaymentStatus::getValues())->default(PaymentStatus::UNPAID->value);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('material_transactions');
    }
};
