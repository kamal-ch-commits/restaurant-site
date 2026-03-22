<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected OrderService $orderService)
    {
    }

    public function index()
    {
        return Payment::query()->with(['order.table', 'cashier.role'])->latest('paid_at')->get();
    }

    public function store(StorePaymentRequest $request, Order $order)
    {
        return $this->orderService->pay($order, $request->validated(), $request->user());
    }
}
