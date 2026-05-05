<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('product_id');
            $table->string('product_name');
            $table->string('category')->nullable();   // e.g. Meat, Buns, Sauces
            $table->string('unit_type')->nullable();  // e.g. pcs, kg, pack, box
            $table->integer('min_stock_level')->default(10);
            $table->integer('total_quantity')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
