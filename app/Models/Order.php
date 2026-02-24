<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\OrderStatus;
use BelongsToTenant;

class Order extends Model
{
    public function courier(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    public function statusHistory(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)
            ->orderBy('changed_at', 'desc');
    }

    protected $casts = [
        'status' => OrderStatus::class,
        'delivery_date' => 'datetime',
    ];
}
