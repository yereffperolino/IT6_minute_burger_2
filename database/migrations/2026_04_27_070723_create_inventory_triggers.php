<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Trigger for increasing quantity on delivery
        DB::unprepared('
            CREATE TRIGGER trg_AfterDeliveryInsert AFTER INSERT ON delivery_details
            FOR EACH ROW
            BEGIN
                UPDATE products SET current_quantity = current_quantity + NEW.quantity_received WHERE id = NEW.product_id;
            END
        ');

        // Trigger for decreasing quantity on stock out
        DB::unprepared('
            CREATE TRIGGER trg_AfterStockOutInsert AFTER INSERT ON stock_outs
            FOR EACH ROW
            BEGIN
                UPDATE products SET current_quantity = current_quantity - NEW.quantity_removed WHERE id = NEW.product_id;
            END
        ');

        // Trigger for updating unit cost
        DB::unprepared('
            CREATE TRIGGER trg_UpdateProductPrice AFTER INSERT ON delivery_details
            FOR EACH ROW
            BEGIN
                UPDATE products SET unit_cost = NEW.unit_cost WHERE id = NEW.product_id;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_AfterDeliveryInsert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_AfterStockOutInsert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_UpdateProductPrice');
    }
};
