<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inventory (Products) — parameter renamed to 'product' for implicit binding
    Route::resource('inventory', InventoryController::class)->parameters([
        'inventory' => 'product',
    ]);

    // Delivery (Stock-In)
    Route::get('/delivery/create', [DeliveryController::class, 'create'])->name('delivery.create');
    Route::post('/delivery',       [DeliveryController::class, 'store'])->name('delivery.store');

    // Stock-Out
    Route::get('/stockout/create',                    [StockOutController::class, 'create'])->name('stockout.create');
    Route::post('/stockout',                          [StockOutController::class, 'store'])->name('stockout.store');
    Route::get('/stockout/batches/{product}',         [StockOutController::class, 'batches'])->name('stockout.batches');

    // Suppliers
    Route::resource('suppliers', SupplierController::class);

    // Profile
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
