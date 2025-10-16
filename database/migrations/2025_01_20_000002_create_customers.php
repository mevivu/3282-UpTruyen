<?php

use App\Enums\Customer\CustomerCategory;
use App\Enums\Customer\CustomerStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->string('password'); // Mật khẩu Khách hàng

            $table->string('customer_lastname', 200); // Họ và Tên lót Khách hàng
            $table->string('customer_firstname', 200); // Tên Khách hàng
            $table->string('customer_phone', 200)->unique(); // Số điện thoại Khách hàng
            $table->string('customer_email', 200)->nullable()->unique(); // Email Khách hàng
            $table->string('customer_address')->nullable(); // Địa chỉ Khách hàng
            $table->date('customer_birthday')->nullable(); // Ngày sinh Khách hàng
            $table->tinyInteger('customer_gender')->nullable(); // Giới tính Khách hàng
            $table->string('customer_avatar')->nullable(); // Ảnh đại diện Khách hàng

            $table->string('customer_deviceToken')->nullable(); // DeviceToken Khách hàng
            $table->longText('customer_description')->nullable(); // Miêu tả - Ghi chú Khách hàng

            $table->unsignedBigInteger('customer_category_id')->nullable(); // Loại khách hàng
            $table->foreign('customer_category_id')->references('id')->on('customer_categories')->onDelete('set null');

            $table->unsignedBigInteger('province_id');
            $table->foreign('province_id')->references('id')->on('provinces')->onDelete('cascade');

            $table->unsignedBigInteger('ward_id');
            $table->foreign('ward_id')->references('id')->on('wards')->onDelete('cascade');

            $table->char('code', 50)->nullable();
            $table->string('token_get_password')->nullable();

            // Loại xe cần mua (lấy từ loại phương tiện)
            $table->unsignedBigInteger('vehicle_type_id')->nullable();

            $table->unsignedBigInteger('admin_id');
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');

            // Báo giá
            $table->double('quotation_price')->nullable();

            $table->longText('approaches')->nullable();

            $table->tinyInteger('is_first_approach')->default(0);
            $table->tinyInteger('is_quotation_sent')->default(0);
            $table->tinyInteger('is_car_viewed')->default(0);

            $table->text('note')->nullable();

            // Nếu có liên kết với bảng vehicle_types
            $table->foreign('vehicle_type_id')->references('id')->on('vehicle_types')->nullOnDelete();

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
        Schema::dropIfExists('customers');
    }
};
