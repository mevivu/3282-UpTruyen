<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('material_transaction_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id');
            $table->unsignedBigInteger('material_id');
            $table->integer('quantity');
            $table->double('unit_price')->default(0);
            $table->double('total_price')->default(0);

            $table->timestamps();

            $table->foreign('transaction_id')->references('id')->on('material_transactions')->onDelete('cascade');
            $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('material_transaction_items');
    }
};
