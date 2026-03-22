<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Http\Resources\TableResource;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReservationController extends Controller
{
    public function __construct(protected ReservationService $reservationService)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return ReservationResource::collection(
            Reservation::query()->with(['client', 'table'])->latest('reserved_from')->get()
        );
    }

    public function store(StoreReservationRequest $request): ReservationResource
    {
        return new ReservationResource($this->reservationService->create($request->validated()));
    }

    public function show(Reservation $reservation): ReservationResource
    {
        return new ReservationResource($reservation->load(['client', 'table']));
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation): ReservationResource
    {
        return new ReservationResource($this->reservationService->update($reservation, $request->validated()));
    }

    public function destroy(Reservation $reservation): JsonResponse
    {
        $this->reservationService->delete($reservation);

        return response()->json(['message' => 'Reservation deleted.']);
    }

    public function availableTables(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'reserved_from' => ['required', 'date'],
            'reserved_until' => ['required', 'date', 'after:reserved_from'],
            'guest_count' => ['nullable', 'integer', 'min:1'],
        ]);

        $tables = RestaurantTable::query()
            ->when($request->filled('guest_count'), fn ($query) => $query->where('capacity', '>=', $request->integer('guest_count')))
            ->get()
            ->reject(function (RestaurantTable $table) use ($request) {
                try {
                    $this->reservationService->assertTableAvailable(
                        $table->id,
                        $request->string('reserved_from')->toString(),
                        $request->string('reserved_until')->toString()
                    );

                    return false;
                } catch (\Throwable) {
                    return true;
                }
            })
            ->values();

        return TableResource::collection($tables);
    }
}
