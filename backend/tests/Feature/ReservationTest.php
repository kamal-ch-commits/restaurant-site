<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_add_reservation(): void
    {
        $this->seedPlatform();

        Sanctum::actingAs($this->userByEmail('cashier@restaurant.test'));

        $response = $this->postJson('/api/reservations', [
            'client' => [
                'full_name' => 'Client Test',
                'phone' => '+212612345678',
                'email' => 'client@example.com',
            ],
            'restaurant_table_id' => 1,
            'guest_count' => 2,
            'reserved_from' => now()->addDay()->setHour(20)->toDateTimeString(),
            'reserved_until' => now()->addDay()->setHour(22)->toDateTimeString(),
            'status' => 'confirmed',
        ]);

        $response->assertCreated()->assertJsonPath('data.table.number', 'T1');
        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_double_reservation_is_rejected_for_same_slot(): void
    {
        $this->seedPlatform();

        Sanctum::actingAs($this->userByEmail('cashier@restaurant.test'));

        $payload = [
            'client' => [
                'full_name' => 'Client One',
                'phone' => '+212612345678',
                'email' => 'client1@example.com',
            ],
            'restaurant_table_id' => 2,
            'guest_count' => 2,
            'reserved_from' => now()->addDay()->setHour(19)->toDateTimeString(),
            'reserved_until' => now()->addDay()->setHour(21)->toDateTimeString(),
            'status' => 'confirmed',
        ];

        $this->postJson('/api/reservations', $payload)->assertCreated();

        $payload['client']['full_name'] = 'Client Two';
        $payload['client']['email'] = 'client2@example.com';

        $this->postJson('/api/reservations', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors('restaurant_table_id');
    }
}
