<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function create(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            $table = RestaurantTable::query()->findOrFail($data['restaurant_table_id']);

            if ($data['guest_count'] > $table->capacity) {
                throw ValidationException::withMessages([
                    'guest_count' => 'The selected table cannot host that many guests.',
                ]);
            }

            $this->assertTableAvailable($table->id, $data['reserved_from'], $data['reserved_until']);

            $client = Client::query()->create($data['client']);

            $reservation = Reservation::query()->create([
                'client_id' => $client->id,
                'restaurant_table_id' => $table->id,
                'guest_count' => $data['guest_count'],
                'reserved_from' => $data['reserved_from'],
                'reserved_until' => $data['reserved_until'],
                'status' => $data['status'] ?? Reservation::STATUS_PENDING,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->syncTableStatus($table);

            return $reservation->load(['client', 'table']);
        });
    }

    public function update(Reservation $reservation, array $data): Reservation
    {
        return DB::transaction(function () use ($reservation, $data) {
            $table = RestaurantTable::query()->findOrFail($data['restaurant_table_id']);

            if ($data['guest_count'] > $table->capacity) {
                throw ValidationException::withMessages([
                    'guest_count' => 'The selected table cannot host that many guests.',
                ]);
            }

            $this->assertTableAvailable($table->id, $data['reserved_from'], $data['reserved_until'], $reservation->id);

            $reservation->client()->update($data['client']);
            $previousTable = $reservation->table;

            $reservation->update([
                'restaurant_table_id' => $table->id,
                'guest_count' => $data['guest_count'],
                'reserved_from' => $data['reserved_from'],
                'reserved_until' => $data['reserved_until'],
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
            ]);

            if ($previousTable && $previousTable->isNot($table)) {
                $this->syncTableStatus($previousTable->fresh());
            }

            $this->syncTableStatus($table);

            return $reservation->fresh()->load(['client', 'table']);
        });
    }

    public function delete(Reservation $reservation): void
    {
        DB::transaction(function () use ($reservation) {
            $table = $reservation->table;
            $client = $reservation->client;
            $reservation->delete();

            if ($client && $client->reservations()->count() === 0) {
                $client->delete();
            }

            if ($table) {
                $this->syncTableStatus($table->fresh());
            }
        });
    }

    public function assertTableAvailable(int $tableId, string $from, string $until, ?int $ignoreReservationId = null): void
    {
        $fromTime = Carbon::parse($from);
        $untilTime = Carbon::parse($until);

        $query = Reservation::query()
            ->where('restaurant_table_id', $tableId)
            ->whereNotIn('status', [Reservation::STATUS_CANCELLED, Reservation::STATUS_COMPLETED])
            ->where(function ($query) use ($fromTime, $untilTime) {
                $query
                    ->where('reserved_from', '<', $untilTime)
                    ->where('reserved_until', '>', $fromTime);
            });

        if ($ignoreReservationId) {
            $query->whereKeyNot($ignoreReservationId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'restaurant_table_id' => 'This table is already reserved for the selected time slot.',
            ]);
        }
    }

    public function syncTableStatus(RestaurantTable $table): void
    {
        if (! $table) {
            return;
        }

        $hasActiveReservation = $table->reservations()
            ->whereNotIn('status', [Reservation::STATUS_CANCELLED, Reservation::STATUS_COMPLETED])
            ->where('reserved_until', '>=', now())
            ->exists();

        if ($table->orders()->whereNotIn('status', ['paid', 'cancelled'])->exists()) {
            $table->update(['status' => RestaurantTable::STATUS_OCCUPIED]);

            return;
        }

        $table->update([
            'status' => $hasActiveReservation
                ? RestaurantTable::STATUS_RESERVED
                : RestaurantTable::STATUS_FREE,
        ]);
    }
}
