<?php

namespace App\Model;

use App\Model\Order;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryMethod extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status',
    ];

    /**
     * Get orders using this delivery method.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}