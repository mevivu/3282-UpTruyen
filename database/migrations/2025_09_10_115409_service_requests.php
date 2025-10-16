<?php

use App\Enums\DefaultStatus;
use App\Enums\Service\ServiceType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade'); // giả sử đã có bảng vehicles
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->text('note')->nullable();
            $table->string('images')->nullable(); // lưu mảng ảnh
            $table->enum('status', DefaultStatus::getValues())->default(DefaultStatus::Pending->value);
            $table->enum('type', ServiceType::getValues())->default(ServiceType::Warranty->value);
            $table->text('vehicle_condition_note')->nullable();
            $table->tinyInteger('is_reviewed')->default(0);
            $table->timestamp('date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_requests');
    }
};
