<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getMetrics(): array
    {
        $today = now()->toDateString();
        $tableCount = RestaurantTable::query()->count();
        $occupiedCount = RestaurantTable::query()
            ->whereIn('status', [RestaurantTable::STATUS_OCCUPIED, RestaurantTable::STATUS_RESERVED])
            ->count();

        $topDishes = OrderItem::query()
            ->select('menu_items.name', DB::raw('SUM(order_items.quantity) as total_quantity'))
            ->join('menu_items', 'menu_items.id', '=', 'order_items.menu_item_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereDate('orders.created_at', $today)
            ->groupBy('menu_items.name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        return [
            'reservations_today' => Reservation::query()->whereDate('reserved_from', $today)->count(),
            'orders_today' => Order::query()->whereDate('created_at', $today)->count(),
            'daily_revenue' => (float) Order::query()->whereDate('paid_at', $today)->sum('total'),
            'top_dishes' => $topDishes,
            'table_occupancy_rate' => $tableCount > 0 ? round(($occupiedCount / $tableCount) * 100, 2) : 0,
            'stock_summary' => [
                'ingredients_total' => Ingredient::query()->count(),
                'ingredients_low' => Ingredient::query()
                    ->whereColumn('current_quantity', '<=', 'minimum_quantity')
                    ->count(),
                'active_alerts' => Ingredient::query()
                    ->whereColumn('current_quantity', '<=', 'minimum_quantity')
                    ->pluck('name'),
            ],
        ];
    }
}
