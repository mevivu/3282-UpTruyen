<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('name');          // Tên vật tư (VD: Dầu nhớt 5W-30, Lọc gió Toyota Innova)
            $table->string('unit');          // Đơn vị tính (chai, lít, cái, bộ...)
            $table->integer('stock')->default(0); // Tồn kho hiện tại
            $table->double('unit_price')->default(0); // Giá vốn hoặc giá xuất chuẩn
            $table->double('import_price')->default(0); // Giá nhập
            $table->string('description')->nullable(); // Mô tả
            $table->string('avatar')->nullable(); // Ảnh đại diện
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('material_categories')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('materials');
    }
};
