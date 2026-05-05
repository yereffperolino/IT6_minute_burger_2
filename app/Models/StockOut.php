<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOut extends Model
{
    protected $primaryKey = 'stock_out_id';

    protected $fillable = [
        'product_id',
        'staff_id',
        'delivery_detail_id',
        'quantity_removed',
        'reason',
        'date_removed',
    ];

    protected $casts = [
        'date_removed' => 'date',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    /** The specific batch this stock-out was drawn from */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(DeliveryDetail::class, 'delivery_detail_id', 'delivery_detail_id');
    }
}
