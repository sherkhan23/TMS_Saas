<?php

trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        if (!app()->bound('currentTenant')) {
            return;
        }
        static::addGlobalScope('tenant', function ($builder) {
            if ($tenant = app('currentTenant')) {
                $builder->where('tenant_id', $tenant->id);
            }
        });

        static::creating(function ($model) {
            if ($tenant = app('currentTenant')) {
                $model->tenant_id = $tenant->id;
            }
        });
    }
}
