<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $primaryKey = 'supplier_id';

    protected $fillable = [
        'supplier_name',
        'phone_number',
        'email',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function deliveryHeaders(): HasMany
    {
        return $this->hasMany(DeliveryHeader::class, 'supplier_id', 'supplier_id');
    }
}
