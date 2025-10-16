<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('repair_orders')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->integer('quantity');
            $table->double('unit_price')->default(0);
            $table->double('total_price')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_order_items');
    }
};
