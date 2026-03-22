<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_waiter_can_create_order_for_a_table(): void
    {
        $this->seedPlatform();

        Sanctum::actingAs($this->userByEmail('waiter@restaurant.test'));

        $response = $this->postJson('/api/orders', [
            'restaurant_table_id' => 1,
            'items' => [
                ['menu_item_id' => 1, 'quantity' => 2],
            ],
        ]);

        $response->assertOk()->assertJsonPath('data.status', 'draft');
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_kitchen_status_can_progress_after_submission(): void
    {
        $this->seedPlatform();

        Sanctum::actingAs($this->userByEmail('waiter@restaurant.test'));

        $orderId = $this->postJson('/api/orders', [
            'restaurant_table_id' => 1,
            'items' => [['menu_item_id' => 1, 'quantity' => 1]],
        ])->json('data.id');

        $this->postJson("/api/orders/{$orderId}/submit")->assertOk();

        Sanctum::actingAs($this->userByEmail('kitchen@restaurant.test'));
        $this->patchJson("/api/kitchen/orders/{$orderId}/status", ['status' => 'in_preparation'])->assertOk();
        $this->patchJson("/api/kitchen/orders/{$orderId}/status", ['status' => 'ready'])->assertOk();
        $this->patchJson("/api/kitchen/orders/{$orderId}/status", ['status' => 'served'])->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'status' => Order::STATUS_SERVED,
        ]);
    }

    public function test_cashier_can_pay_order_and_paid_order_cannot_be_modified(): void
    {
        $this->seedPlatform();

        Sanctum::actingAs($this->userByEmail('waiter@restaurant.test'));
        $orderId = $this->postJson('/api/orders', [
            'restaurant_table_id' => 1,
            'items' => [['menu_item_id' => 1, 'quantity' => 1]],
        ])->json('data.id');

        Sanctum::actingAs($this->userByEmail('cashier@restaurant.test'));
        $order = Order::query()->findOrFail($orderId);

        $this->postJson("/api/orders/{$orderId}/payments", [
            'method' => 'cash',
            'amount' => $order->total,
        ])->assertCreated();

        $this->putJson("/api/orders/{$orderId}", [
            'items' => [['menu_item_id' => 1, 'quantity' => 2]],
        ])->assertStatus(422);
    }

    public function test_stock_is_updated_after_order_submission(): void
    {
        $this->seedPlatform();

        $initialQuantity = (float) Ingredient::query()->where('name', 'Pates')->value('current_quantity');

        Sanctum::actingAs($this->userByEmail('waiter@restaurant.test'));

        $orderId = $this->postJson('/api/orders', [
            'restaurant_table_id' => 1,
            'items' => [['menu_item_id' => 1, 'quantity' => 1]],
        ])->json('data.id');

        $this->postJson("/api/orders/{$orderId}/submit")->assertOk();

        $updatedQuantity = (float) Ingredient::query()->where('name', 'Pates')->value('current_quantity');

        $this->assertSame($initialQuantity - 180.0, $updatedQuantity);
        $this->assertDatabaseCount('stock_movements', 3);
    }
}
