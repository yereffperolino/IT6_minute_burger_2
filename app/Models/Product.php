<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['product_name', 'current_quantity', 'expiration_date', 'unit_cost', 'stock_status'];

    protected $casts = [
        'expiration_date' => 'date',
    ];

    public function deliveryDetails(): HasMany
    {
        return $this->hasMany(DeliveryDetail::class);
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->current_quantity <= $this->stock_status;
    }
}
