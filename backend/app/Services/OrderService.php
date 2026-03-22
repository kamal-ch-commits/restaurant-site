<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        protected StockService $stockService,
        protected ReservationService $reservationService
    ) {
    }

    public function create(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $table = RestaurantTable::query()->findOrFail($data['restaurant_table_id']);
            $reservation = $this->resolveReservation($data['reservation_id'] ?? null, $table->id);

            $order = Order::query()->create([
                'restaurant_table_id' => $table->id,
                'reservation_id' => $reservation?->id,
                'created_by' => $user->id,
                'status' => Order::STATUS_DRAFT,
            ]);

            $this->syncItems($order, $data['items']);
            $this->recalculate($order, (float) ($data['tax_rate'] ?? 0.1));

            $table->update(['status' => RestaurantTable::STATUS_OCCUPIED]);

            return $order->fresh()->load($this->relations());
        });
    }

    public function update(Order $order, array $data): Order
    {
        if ($order->isLocked()) {
            throw ValidationException::withMessages([
                'order' => 'Paid or cancelled orders cannot be modified.',
            ]);
        }

        return DB::transaction(function () use ($order, $data) {
            $this->syncItems($order, $data['items']);
            $this->recalculate($order, (float) ($data['tax_rate'] ?? 0.1));

            return $order->fresh()->load($this->relations());
        });
    }

    public function submit(Order $order, User $user): Order
    {
        if ($order->isLocked()) {
            throw ValidationException::withMessages([
                'order' => 'This order can no longer be submitted.',
            ]);
        }

        if ($order->status !== Order::STATUS_DRAFT) {
            throw ValidationException::withMessages([
                'status' => 'Only draft orders can be sent to the kitchen.',
            ]);
        }

        return DB::transaction(function () use ($order, $user) {
            $this->stockService->deductForOrder($order, $user);

            $order->update([
                'status' => Order::STATUS_PENDING,
                'submitted_at' => now(),
            ]);

            return $order->fresh()->load($this->relations());
        });
    }

    public function updateKitchenStatus(Order $order, string $status): Order
    {
        $allowedTransitions = [
            Order::STATUS_PENDING => [Order::STATUS_IN_PREPARATION],
            Order::STATUS_IN_PREPARATION => [Order::STATUS_READY],
            Order::STATUS_READY => [Order::STATUS_SERVED],
            Order::STATUS_SERVED => [],
        ];

        $current = $order->status;

        if (! isset($allowedTransitions[$current]) || ! in_array($status, $allowedTransitions[$current], true)) {
            throw ValidationException::withMessages([
                'status' => "Invalid kitchen transition from {$current} to {$status}.",
            ]);
        }

        $order->update([
            'status' => $status,
            'served_at' => $status === Order::STATUS_SERVED ? now() : $order->served_at,
        ]);

        if ($status === Order::STATUS_SERVED) {
            $order->table()->update(['status' => RestaurantTable::STATUS_OCCUPIED]);
        }

        return $order->fresh()->load($this->relations());
    }

    public function pay(Order $order, array $data, User $user): Payment
    {
        if ($order->payment()->exists()) {
            throw ValidationException::withMessages([
                'payment' => 'This order has already been paid.',
            ]);
        }

        if ((float) $data['amount'] < (float) $order->total) {
            throw ValidationException::withMessages([
                'amount' => 'Payment amount must cover the full order total.',
            ]);
        }

        return DB::transaction(function () use ($order, $data, $user) {
            $payment = Payment::query()->create([
                'order_id' => $order->id,
                'received_by' => $user->id,
                'method' => $data['method'],
                'amount' => $data['amount'],
                'status' => 'paid',
                'reference' => $data['reference'] ?? null,
                'paid_at' => now(),
            ]);

            $order->update([
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
            ]);

            $this->reservationService->syncTableStatus($order->table()->firstOrFail());

            return $payment->load(['order', 'cashier']);
        });
    }

    protected function syncItems(Order $order, array $items): void
    {
        $order->items()->delete();

        foreach ($items as $item) {
            $menuItem = MenuItem::query()->findOrFail($item['menu_item_id']);

            if (! $menuItem->is_available) {
                throw ValidationException::withMessages([
                    'items' => "Menu item {$menuItem->name} is currently unavailable.",
                ]);
            }

            OrderItem::query()->create([
                'order_id' => $order->id,
                'menu_item_id' => $menuItem->id,
                'quantity' => $item['quantity'],
                'unit_price' => $menuItem->price,
                'line_total' => $menuItem->price * $item['quantity'],
                'notes' => $item['notes'] ?? null,
            ]);
        }
    }

    public function recalculate(Order $order, float $taxRate = 0.1): void
    {
        $subtotal = (float) $order->items()->sum('line_total');
        $taxAmount = round($subtotal * $taxRate, 2);

        $order->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total' => $subtotal + $taxAmount,
        ]);
    }

    protected function resolveReservation(?int $reservationId, int $tableId): ?Reservation
    {
        if (! $reservationId) {
            return null;
        }

        $reservation = Reservation::query()->findOrFail($reservationId);

        if ((int) $reservation->restaurant_table_id !== $tableId) {
            throw ValidationException::withMessages([
                'reservation_id' => 'The reservation does not match the selected table.',
            ]);
        }

        return $reservation;
    }

    protected function relations(): array
    {
        return [
            'table',
            'reservation.client',
            'creator.role',
            'items.menuItem.category',
            'payment',
        ];
    }
}
