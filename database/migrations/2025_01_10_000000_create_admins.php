<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('fullname')->nullable();
            $table->string('email')->unique()->nullable();
            $table->char('phone', 20)->unique()->nullable();
            $table->date('birthday')->nullable();
            $table->tinyInteger('gender')->nullable();
            $table->text('avatar')->nullable();
            $table->text('address')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();

            $table->tinyInteger('is_approved')->default(0); // Trạng thái của: pending, approved, paused
            $table->text('description')->nullable(); // Mô tả về
            $table->string('device_token')->nullable(); // Token thiết bị để thông báo đẩy
            $table->string('id_card')->nullable(); // Số căn cước công dân
            $table->date('id_card_issued_date')->nullable(); // Ngày cấp căn cước công dân
            $table->string('id_card_issued_place')->nullable(); // Nơi cấp căn cước công dân
            $table->string('id_card_front')->nullable(); // Ảnh mặt trước căn cước công dân
            $table->string('id_card_back')->nullable(); // Ảnh mặt sau căn cước công dân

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
        Schema::dropIfExists('admins');
    }
};
