<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateKitchenStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KitchenController extends Controller
{
    public function __construct(protected OrderService $orderService)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return OrderResource::collection(
            Order::query()
                ->with(['table', 'items.menuItem'])
                ->whereIn('status', [
                    Order::STATUS_PENDING,
                    Order::STATUS_IN_PREPARATION,
                    Order::STATUS_READY,
                    Order::STATUS_SERVED,
                ])
                ->latest()
                ->get()
        );
    }

    public function updateStatus(UpdateKitchenStatusRequest $request, Order $order): OrderResource
    {
        return new OrderResource($this->orderService->updateKitchenStatus($order, $request->validated()['status']));
    }
}
