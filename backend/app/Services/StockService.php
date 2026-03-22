<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Order;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function deductForOrder(Order $order, ?User $user = null): void
    {
        $order->loadMissing('items.menuItem.ingredients');

        foreach ($order->items as $item) {
            foreach ($item->menuItem->ingredients as $ingredient) {
                $requiredQuantity = (float) $ingredient->pivot->quantity * $item->quantity;
                $currentQuantity = (float) $ingredient->current_quantity;

                if ($currentQuantity < $requiredQuantity) {
                    throw ValidationException::withMessages([
                        'stock' => "Insufficient stock for ingredient {$ingredient->name}.",
                    ]);
                }

                $newQuantity = $currentQuantity - $requiredQuantity;

                $ingredient->update(['current_quantity' => $newQuantity]);

                StockMovement::query()->create([
                    'ingredient_id' => $ingredient->id,
                    'menu_item_id' => $item->menu_item_id,
                    'order_id' => $order->id,
                    'user_id' => $user?->id,
                    'type' => StockMovement::TYPE_OUT,
                    'quantity' => $requiredQuantity,
                    'quantity_before' => $currentQuantity,
                    'quantity_after' => $newQuantity,
                    'reason' => 'Automatic deduction after order submission.',
                ]);
            }
        }
    }

    public function adjust(Ingredient $ingredient, string $type, float $quantity, ?string $reason, ?User $user = null): Ingredient
    {
        $before = (float) $ingredient->current_quantity;
        $after = $type === StockMovement::TYPE_IN ? $before + $quantity : $quantity;

        $ingredient->update(['current_quantity' => $after]);

        StockMovement::query()->create([
            'ingredient_id' => $ingredient->id,
            'user_id' => $user?->id,
            'type' => $type,
            'quantity' => $quantity,
            'quantity_before' => $before,
            'quantity_after' => $after,
            'reason' => $reason,
        ]);

        return $ingredient->fresh();
    }
}
