<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    protected $primaryKey = 'staff_id';

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'role',
        'email',
    ];

    // ── Relationships ──────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryHeaders(): HasMany
    {
        return $this->hasMany(DeliveryHeader::class, 'staff_id', 'staff_id');
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'staff_id', 'staff_id');
    }

    // ── Accessors ──────────────────────────────────────────────────

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
