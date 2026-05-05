<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryDetail extends Model
{
    protected $primaryKey = 'delivery_detail_id';

    protected $fillable = [
        'delivery_id',
        'product_id',
        'quantity_received',
        'unit_cost',
        'expiration_date',
        'remaining_stock',
    ];

    protected $casts = [
        'expiration_date' => 'date',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function deliveryHeader(): BelongsTo
    {
        return $this->belongsTo(DeliveryHeader::class, 'delivery_id', 'delivery_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'delivery_detail_id', 'delivery_detail_id');
    }

    // ── Accessors ──────────────────────────────────────────────────

    public function getIsDepletedAttribute(): bool
    {
        return $this->remaining_stock <= 0;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiration_date && $this->expiration_date->isPast();
    }
}
