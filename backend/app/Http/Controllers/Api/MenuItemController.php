<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuItemController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return MenuItemResource::collection(
            MenuItem::query()->with(['category', 'ingredients'])->orderBy('name')->get()
        );
    }

    public function store(StoreMenuItemRequest $request): MenuItemResource
    {
        $payload = $request->validated();
        $ingredients = collect($payload['ingredients'] ?? []);
        unset($payload['ingredients']);

        $menuItem = MenuItem::query()->create($payload);
        $menuItem->ingredients()->sync(
            $ingredients->mapWithKeys(fn ($item) => [$item['ingredient_id'] => ['quantity' => $item['quantity']]])->all()
        );

        return new MenuItemResource($menuItem->load(['category', 'ingredients']));
    }

    public function show(MenuItem $menuItem): MenuItemResource
    {
        return new MenuItemResource($menuItem->load(['category', 'ingredients']));
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): MenuItemResource
    {
        $payload = $request->validated();
        $ingredients = collect($payload['ingredients'] ?? []);
        unset($payload['ingredients']);

        $menuItem->update($payload);
        $menuItem->ingredients()->sync(
            $ingredients->mapWithKeys(fn ($item) => [$item['ingredient_id'] => ['quantity' => $item['quantity']]])->all()
        );

        return new MenuItemResource($menuItem->load(['category', 'ingredients']));
    }

    public function destroy(MenuItem $menuItem): JsonResponse
    {
        $menuItem->delete();

        return response()->json(['message' => 'Menu item deleted.']);
    }
}
