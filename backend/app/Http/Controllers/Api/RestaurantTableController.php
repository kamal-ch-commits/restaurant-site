<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRestaurantTableRequest;
use App\Http\Requests\UpdateRestaurantTableRequest;
use App\Http\Resources\TableResource;
use App\Models\RestaurantTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RestaurantTableController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TableResource::collection(RestaurantTable::query()->orderBy('number')->get());
    }

    public function store(StoreRestaurantTableRequest $request): TableResource
    {
        $table = RestaurantTable::query()->create($request->validated());

        return new TableResource($table);
    }

    public function show(RestaurantTable $table): TableResource
    {
        return new TableResource($table);
    }

    public function update(UpdateRestaurantTableRequest $request, RestaurantTable $table): TableResource
    {
        $table->update($request->validated());

        return new TableResource($table);
    }

    public function destroy(RestaurantTable $table): JsonResponse
    {
        $table->delete();

        return response()->json(['message' => 'Table deleted.']);
    }
}
