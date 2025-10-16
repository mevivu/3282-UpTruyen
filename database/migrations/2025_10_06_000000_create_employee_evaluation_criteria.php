<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_evaluation_criteria', function (Blueprint $table) {
            $table->id();

            // Tên tiêu chí
            $table->string('name')->comment('Tên tiêu chí đánh giá');
            $table->string('department')->nullable()->comment('Phòng ban');
            // Điểm chuẩn
            $table->unsignedTinyInteger('score')->default(0)->comment('Điểm chuẩn của tiêu chí');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_evaluation_criteria');
    }
};
