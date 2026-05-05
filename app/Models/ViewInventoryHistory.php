<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Read-only model for SQL VIEW: view_inventory_history
 *
 * Actual columns: Delivery_Date, Product_Name, Quantity_Received,
 *                 Remaining_Stock, Expiration_Date, Supplier_Name
 */
class ViewInventoryHistory extends Model
{
    protected $table      = 'view_inventory_history';
    protected $primaryKey = null;
    public    $incrementing = false;
    public    $timestamps   = false;

    protected $casts = [
        'Delivery_Date'     => 'date',
        'Expiration_Date'   => 'date',
        'Quantity_Received' => 'integer',
        'Remaining_Stock'   => 'integer',
    ];
}
