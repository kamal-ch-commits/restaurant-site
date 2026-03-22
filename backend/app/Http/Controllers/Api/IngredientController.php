<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdjustStockRequest;
use App\Http\Requests\StoreIngredientRequest;
use App\Http\Requests\UpdateIngredientRequest;
use App\Http\Resources\IngredientResource;
use App\Models\Ingredient;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IngredientController extends Controller
{
    public function __construct(protected StockService $stockService)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return IngredientResource::collection(
            Ingredient::query()->with('stockMovements')->orderBy('name')->get()
        );
    }

    public function store(StoreIngredientRequest $request): IngredientResource
    {
        $ingredient = Ingredient::query()->create($request->validated());

        return new IngredientResource($ingredient);
    }

    public function show(Ingredient $ingredient): IngredientResource
    {
        return new IngredientResource($ingredient->load('stockMovements'));
    }

    public function update(UpdateIngredientRequest $request, Ingredient $ingredient): IngredientResource
    {
        $ingredient->update($request->validated());

        return new IngredientResource($ingredient);
    }

    public function adjust(AdjustStockRequest $request, Ingredient $ingredient): IngredientResource
    {
        $type = $request->validated()['type'] === 'in' ? StockMovement::TYPE_IN : StockMovement::TYPE_ADJUSTMENT;
        $updated = $this->stockService->adjust(
            $ingredient,
            $type,
            (float) $request->validated()['quantity'],
            $request->validated()['reason'] ?? null,
            $request->user()
        );

        return new IngredientResource($updated);
    }

    public function destroy(Ingredient $ingredient): JsonResponse
    {
        $ingredient->delete();

        return response()->json(['message' => 'Ingredient deleted.']);
    }
}
