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
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            $table->string('license_plate')->nullable();
            $table->string('vin')->nullable();

            $table->longText('gallery')->nullable();

            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');

            $table->unsignedBigInteger('vehicle_type_id');
            $table->foreign('vehicle_type_id')->references('id')->on('vehicle_types')->onDelete('cascade');

            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');

            $table->string('color')->nullable();
            $table->string('manufacture_year')->nullable();

            $table->integer('price')->nullable();
            $table->string('avatar')->nullable();

            $table->text('description')->nullable();
            $table->text('warranty_information')->nullable();

            $table->text('specifications')->nullable();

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
        Schema::dropIfExists('vehicles');
    }
};
