<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Read-only model for SQL VIEW: view_wastage_tracking
 *
 * Actual columns: Date_removed, Product_Name, Quantity_Removed, Reason, Authorized_By
 */
class ViewWastageTracking extends Model
{
    protected $table      = 'view_wastage_tracking';
    protected $primaryKey = null;
    public    $incrementing = false;
    public    $timestamps   = false;

    protected $casts = [
        'Date_removed'     => 'date',
        'Quantity_Removed' => 'integer',
    ];
}
