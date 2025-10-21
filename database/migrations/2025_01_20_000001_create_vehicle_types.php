<?php

use App\Enums\Vehicle\FuelType;
use App\Enums\Vehicle\Transmission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicle_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên loại xe
            $table->text('description')->nullable(); // Mô tả

            $table->enum('fuel_type', FuelType::getValues());

            $table->enum('transmission', Transmission::getValues());

            // Số ghế
            $table->unsignedTinyInteger('seats');

            $table->string('avatar')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_types');
    }
};
