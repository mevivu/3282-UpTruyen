<?php

use App\Enums\Payment\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranty_orders', function (Blueprint $table) {
            $table->id();
            // Người lập phiếu (kế toán) & người thực hiện (kỹ thuật viên)
            $table->foreignId('accountant_id')->constrained('admins')->cascadeOnDelete();
            $table->foreignId('production_id')->constrained('admins')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->cascadeOnDelete();
            $table->foreignId('service_request_id')->nullable()->constrained('service_requests')->cascadeOnDelete();
            $table->boolean('is_accounting_done')->default(0);
            $table->boolean('is_production_done')->default(0);

            $table->text('job_description')->nullable();

            // Chi phí
            $table->double('total_material_amount')->default(0);
            $table->double('total_labor_amount')->default(0);
            $table->double('total_amount')->default(0);

            $table->enum('payment_status', PaymentStatus::getValues())->default(PaymentStatus::PAID->value);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranty_orders');
    }
};
