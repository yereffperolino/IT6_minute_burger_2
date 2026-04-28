<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryDetail extends Model
{
    protected $fillable = ['delivery_header_id', 'product_id', 'quantity_received', 'unit_cost'];

    public function deliveryHeader(): BelongsTo
    {
        return $this->belongsTo(DeliveryHeader::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
