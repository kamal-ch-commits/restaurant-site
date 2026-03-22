<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = Order::query()
            ->with(['table', 'reservation.client', 'creator.role', 'items.menuItem.category', 'payment'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->get();

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): OrderResource
    {
        return new OrderResource($this->orderService->create($request->user(), $request->validated()));
    }

    public function show(Order $order): OrderResource
    {
        return new OrderResource($order->load(['table', 'reservation.client', 'creator.role', 'items.menuItem.category', 'payment']));
    }

    public function update(UpdateOrderRequest $request, Order $order): OrderResource
    {
        return new OrderResource($this->orderService->update($order, $request->validated()));
    }

    public function submit(Order $order, Request $request): OrderResource
    {
        return new OrderResource($this->orderService->submit($order, $request->user()));
    }

    public function destroy(Order $order): JsonResponse
    {
        abort_if($order->payment()->exists(), 422, 'Paid orders cannot be deleted.');
        $table = $order->table;
        $order->delete();

        if ($table) {
            app(\App\Services\ReservationService::class)->syncTableStatus($table->fresh());
        }

        return response()->json(['message' => 'Order deleted.']);
    }
}
