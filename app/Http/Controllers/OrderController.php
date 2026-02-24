<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignCourierRequest;
use App\Http\Requests\ChangeStatusRequest;
use App\Http\Requests\ListOrdersRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionCommitted;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\HttpCache\Store;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ListOrdersRequest $request)
    {
        $orders = $this->orderService->list($request->validated());

        return OrderResource::collection($orders);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(StoreOrderRequest $request)
    {
        $order = $this->orderService->create($request->validated());

        return response()->json($order, 201);
    }

    public function assign(AssignCourierRequest $request, int $id) {
        $order = $this->orderService->assign(
            $id,
            $request->validated()['courier_id']
        );

        return response()->json($order);
    }

    public function changeStatus(ChangeStatusRequest $request, int $id)
    {
        $order = $this->orderService->changeStatus(
            $id,
            $request->validated()['status']
        );

        return response()->json($order);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $order = Order::with(['courier', 'statusHistory'])
            ->findOrFail($id);

        return response()->json([
            'data' => [
                'id' => $order->id,
                'customer_name' => $order->customer_name,
                'customer_phone' => $order->customer_phone,
                'address' => $order->address,
                'total_price' => $order->total_price,
                'status' => $order->status,
                'created_at' => $order->created_at,

                'courier' => $order->courier ? [
                    'id' => $order->courier->id,
                    'name' => $order->courier->name,
                    'phone' => $order->courier->phone,
                ] : null,

                'status_history' => $order->statusHistory->map(function ($history) {
                    return [
                        'status' => $history->status,
                        'changed_at' => $history->changed_at,
                    ];
                }),
            ]
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
