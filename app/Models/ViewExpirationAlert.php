<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Read-only model for SQL VIEW: view_expiration_alert
 *
 * Actual columns: Product_Name, Remaining_Stock, Expiration_Date, Days_Left
 */
class ViewExpirationAlert extends Model
{
    protected $table      = 'view_expiration_alert';
    protected $primaryKey = null;
    public    $incrementing = false;
    public    $timestamps   = false;

    protected $casts = [
        'Expiration_Date'  => 'date',
        'Remaining_Stock'  => 'integer',
        'Days_Left'        => 'integer',
    ];
}
