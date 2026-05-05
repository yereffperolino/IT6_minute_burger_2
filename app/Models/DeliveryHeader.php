<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryHeader extends Model
{
    protected $primaryKey = 'delivery_id';

    protected $fillable = [
        'supplier_id',
        'staff_id',
        'invoice_num',
        'delivery_date',
    ];

    protected $casts = [
        'delivery_date' => 'date',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    public function deliveryDetails(): HasMany
    {
        return $this->hasMany(DeliveryDetail::class, 'delivery_id', 'delivery_id');
    }
}
