<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_headers', function (Blueprint $table) {
            $table->id('delivery_id');
            $table->foreignId('supplier_id')
                  ->constrained('suppliers', 'supplier_id')
                  ->onDelete('cascade');
            $table->foreignId('staff_id')
                  ->constrained('staff', 'staff_id')
                  ->onDelete('cascade');
            $table->string('invoice_num');
            $table->date('delivery_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_headers');
    }
};
