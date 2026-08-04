<?php

use App\Http\Controllers\Customer\AddressController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\FavoriteController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PaymentProofController;
use App\Http\Controllers\Customer\ReturnRequestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('mi-cuenta')->name('customer.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/seguimiento', [OrderController::class, 'tracking'])->name('orders.tracking');
    Route::get('/pedidos/{order:number}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pedidos/{order:number}/imprimir', [OrderController::class, 'printable'])->name('orders.print');
    Route::get('/pedidos/{order:number}/pdf', [OrderController::class, 'pdf'])->name('orders.pdf');
    Route::post('/pedidos/{order:number}/comprobante', [PaymentProofController::class, 'store'])->name('orders.payment-proof.store');
    Route::post('/pedidos/{order:number}/devoluciones', [ReturnRequestController::class, 'store'])->name('orders.returns.store');
    Route::get('/direcciones', [AddressController::class, 'index'])->name('addresses.index');
    Route::get('/favoritos', [FavoriteController::class, 'index'])->name('favorites.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
