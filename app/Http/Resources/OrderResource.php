<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->phone,
            'pickup_address' => $this->pickup_address,
            'delivery_address' => $this->delivery_address,
            'delivery_date' => $this->delivery_date,
            'status' => $this->status,
            'courier' => $this->assignment?->courier ? [
                'id' => $this->assignment->courier->id,
                'name' => $this->assignment->courier->name,
                'phone' => $this->assignment->courier->phone,
            ] : null,
            'status_history' => $this->statusHistories->map(fn($h) => [
                'status' => $h->status,
                'changed_at' => $h->created_at,
            ]),
            'created_at' => $this->created_at,
        ];
    }
}
