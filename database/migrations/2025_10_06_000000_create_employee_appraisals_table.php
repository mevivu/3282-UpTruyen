<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_appraisals', function (Blueprint $table) {
            $table->id();
            $table->string('period', 10); // e.g. 2025-07
            $table->unsignedBigInteger('admin_id');
            $table->string('employee_name');
            $table->string('position')->nullable();
            $table->string('department')->nullable();

            // Raw score maps keyed by input names (self_* and ktt_*)
            $table->json('self_scores');
            $table->json('ktt_scores');

            // Category totals and grand totals
            $table->json('totals_self');
            $table->json('totals_ktt');

            // Reviews and results
            $table->longText('hr_review')->nullable();
            $table->longText('director_review')->nullable();
            $table->longText('final_result')->nullable();

            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_appraisals');
    }
};
