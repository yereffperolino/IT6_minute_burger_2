<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_details', function (Blueprint $table) {
            $table->id('delivery_detail_id');
            $table->foreignId('delivery_id')
                  ->constrained('delivery_headers', 'delivery_id')
                  ->onDelete('cascade');
            $table->foreignId('product_id')
                  ->constrained('products', 'product_id')
                  ->onDelete('cascade');
            $table->integer('quantity_received');
            $table->decimal('unit_cost', 10, 2);
            $table->date('expiration_date')->nullable();
            $table->integer('remaining_stock');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_details');
    }
};
