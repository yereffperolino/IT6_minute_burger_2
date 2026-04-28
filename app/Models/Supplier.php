<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = ['name', 'phone', 'email'];

    public function deliveryHeaders(): HasMany
    {
        return $this->hasMany(DeliveryHeader::class);
    }
}
