<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Courier;
use App\Models\Assignment;
use App\Models\OrderStatusHistory;
use App\Enums\OrderStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use DomainException;

class OrderService
{
    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data) {

            if (!empty($data['external_id'])) {
                $existing = Order::query()->where('tenant_id', $data['tenant_id'] ?? null)
                    ->where('external_id', $data['external_id'])
                    ->first();
                if ($existing) {
                    return $existing;
                }
            }

            $order = Order::create([
                ...$data,
                'status' => OrderStatus::NEW,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status'   => OrderStatus::NEW,
            ]);

            return $order;
        });
    }

    public function list(array $filters): LengthAwarePaginator
    {
        $query = Order::query()->where('tenant_id', auth()->user()->tenant_id);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['delivery_date'])) {
            $query->whereDate('delivery_date', $filters['delivery_date']);
        }

        $perPage = $filters['per_page'] ?? 15;

        return $query
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function assign(int $orderId, int $courierId): Order
    {
        return DB::transaction(function () use ($orderId, $courierId) {

            $order = Order::query()->lockForUpdate()->findOrFail($orderId);

            if ($order->status !== OrderStatus::NEW) {
                throw new DomainException('Order cannot be assigned');
            }

            $courier = Courier::query()->where('active', true)
                ->lockForUpdate()
                ->findOrFail($courierId);

            Assignment::query()->create([
                'order_id' => $order->id,
                'courier_id' => $courier->id,
                'assigned_at' => now(),
            ]);

            $order->update([
                'status' => OrderStatus::ASSIGNED,
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'status'   => OrderStatus::ASSIGNED,
            ]);

            return $order->fresh();
        });
    }

    public function changeStatus(int $orderId, OrderStatus $newStatus): Order
    {
        return DB::transaction(function () use ($orderId, $newStatus) {

            $order = Order::query()->lockForUpdate()->findOrFail($orderId);

            if (!$order->status->canTransitionTo($newStatus)) {
                throw new \Exception('Invalid status transition');
            }

            $order->update([
                'status' => $newStatus,
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'status'   => $newStatus,
            ]);

            return $order->fresh();
        });
    }


    public function cancelExpired(): void
    {
        Order::query()->where('status', OrderStatus::NEW)
            ->where('created_at', '<=', now()->subMinutes(30))
            ->chunkById(100, function ($orders) {
                foreach ($orders as $order) {
                    DB::transaction(function () use ($order) {

                        $order->refresh();

                        if ($order->status !== OrderStatus::NEW) {
                            return;
                        }

                        $order->update([
                            'status' => OrderStatus::CANCELLED,
                        ]);

                        OrderStatusHistory::create([
                            'order_id' => $order->id,
                            'status'   => OrderStatus::CANCELLED,
                            'meta'     => ['reason' => 'auto_cancel_timeout'],
                        ]);
                    });
                }
            });
    }
}
