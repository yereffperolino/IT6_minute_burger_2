<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_outs', function (Blueprint $table) {
            $table->id('stock_out_id');
            $table->foreignId('product_id')
                  ->constrained('products', 'product_id')
                  ->onDelete('cascade');
            $table->foreignId('staff_id')
                  ->constrained('staff', 'staff_id')
                  ->onDelete('cascade');
            $table->foreignId('delivery_detail_id')
                  ->constrained('delivery_details', 'delivery_detail_id')
                  ->onDelete('cascade');
            $table->integer('quantity_removed');
            $table->enum('reason', ['expired', 'damaged', 'spoiled']);
            $table->date('date_removed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_outs');
    }
};
