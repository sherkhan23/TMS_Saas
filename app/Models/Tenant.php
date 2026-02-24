<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tenant extends Model
{

    protected static function booted()
    {
        static::creating(function ($tenant) {
            $tenant->api_key = Str::random(40);
        });
    }
}
