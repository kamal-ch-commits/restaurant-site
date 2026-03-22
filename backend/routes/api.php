<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\IngredientController;
use App\Http\Controllers\Api\KitchenController;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\RestaurantTableController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/dashboard', DashboardController::class)->middleware('permission:dashboard.view');

    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view');

    Route::apiResource('users', UserController::class)->middleware('permission:users.manage');

    Route::get('/tables', [RestaurantTableController::class, 'index'])->middleware('permission:tables.view|tables.manage');
    Route::post('/tables', [RestaurantTableController::class, 'store'])->middleware('permission:tables.manage');
    Route::get('/tables/{table}', [RestaurantTableController::class, 'show'])->middleware('permission:tables.manage');
    Route::put('/tables/{table}', [RestaurantTableController::class, 'update'])->middleware('permission:tables.manage');
    Route::delete('/tables/{table}', [RestaurantTableController::class, 'destroy'])->middleware('permission:tables.manage');

    Route::get('/reservations/available-tables', [ReservationController::class, 'availableTables'])->middleware('permission:reservations.manage');
    Route::get('/reservations', [ReservationController::class, 'index'])->middleware('permission:reservations.view|reservations.manage');
    Route::post('/reservations', [ReservationController::class, 'store'])->middleware('permission:reservations.manage');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->middleware('permission:reservations.view|reservations.manage');
    Route::put('/reservations/{reservation}', [ReservationController::class, 'update'])->middleware('permission:reservations.manage');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->middleware('permission:reservations.manage');

    Route::get('/categories', [CategoryController::class, 'index'])->middleware('permission:menu.view|menu.manage');
    Route::post('/categories', [CategoryController::class, 'store'])->middleware('permission:menu.manage');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->middleware('permission:menu.manage');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->middleware('permission:menu.manage');

    Route::get('/menu-items', [MenuItemController::class, 'index'])->middleware('permission:menu.view|menu.manage');
    Route::post('/menu-items', [MenuItemController::class, 'store'])->middleware('permission:menu.manage');
    Route::get('/menu-items/{menuItem}', [MenuItemController::class, 'show'])->middleware('permission:menu.view|menu.manage');
    Route::put('/menu-items/{menuItem}', [MenuItemController::class, 'update'])->middleware('permission:menu.manage');
    Route::delete('/menu-items/{menuItem}', [MenuItemController::class, 'destroy'])->middleware('permission:menu.manage');

    Route::get('/orders', [OrderController::class, 'index'])->middleware('permission:orders.view|orders.manage');
    Route::post('/orders', [OrderController::class, 'store'])->middleware('permission:orders.manage');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->middleware('permission:orders.view|orders.manage');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->middleware('permission:orders.manage');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->middleware('permission:orders.manage');
    Route::post('/orders/{order}/submit', [OrderController::class, 'submit'])->middleware('permission:orders.manage');

    Route::get('/kitchen/orders', [KitchenController::class, 'index'])->middleware('permission:kitchen.manage');
    Route::patch('/kitchen/orders/{order}/status', [KitchenController::class, 'updateStatus'])->middleware('permission:kitchen.manage');

    Route::get('/payments', [PaymentController::class, 'index'])->middleware('permission:payments.manage');
    Route::post('/orders/{order}/payments', [PaymentController::class, 'store'])->middleware('permission:payments.manage');

    Route::get('/ingredients', [IngredientController::class, 'index'])->middleware('permission:stock.manage');
    Route::post('/ingredients', [IngredientController::class, 'store'])->middleware('permission:stock.manage');
    Route::get('/ingredients/{ingredient}', [IngredientController::class, 'show'])->middleware('permission:stock.manage');
    Route::put('/ingredients/{ingredient}', [IngredientController::class, 'update'])->middleware('permission:stock.manage');
    Route::delete('/ingredients/{ingredient}', [IngredientController::class, 'destroy'])->middleware('permission:stock.manage');
    Route::post('/ingredients/{ingredient}/adjust', [IngredientController::class, 'adjust'])->middleware('permission:stock.manage');
});
