<?php

use App\Enums\TaskStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('material_transaction_id')->nullable()->constrained('material_transactions');

            $table->string('role_name')->comment('Bộ phận thực hiện task');
            $table->string('title')->comment('Nội dung cơ bản của task');
            $table->text('content')->comment('Nội dung của task');
            $table->text('employee_note')->nullable()->comment('Nội dung của task do nhân viên làm');
            $table->enum('status', TaskStatus::getValues())->default(TaskStatus::NotProcessed->value)->comment('Trạng thái của task');

            $table->timestamps();
        });

        Schema::create('order_task_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_task_id')->constrained('order_tasks')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->integer('quantity');
            $table->double('unit_price')->default(0);
            $table->double('total_price')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_tasks');
        Schema::dropIfExists('order_task_items');
    }
};
