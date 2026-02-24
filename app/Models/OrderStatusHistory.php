<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use \BelongsToTenant;

class OrderStatusHistory extends Model
{

    public function order(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

}
