<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\XenditWebhookController;
use App\Models\Ticket;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pay/{id}', [OrderController::class, 'pay'])->name('pay');
});
Route::post('/xendit/webhook', [XenditWebhookController::class, 'handle']);

Route::get('/', [EventController::class, 'index']);

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('events', AdminEventController::class);
    Route::resource('tickets', TicketController::class);
});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/scan', [ScanController::class, 'index']);
    Route::post('/scan', [ScanController::class, 'check']);
    Route::get('/scan/{code}', [ScanController::class, 'verify']);
});

Route::get('/ticket/{id}/download', [TicketController::class, 'download'])
    ->middleware('auth')
    ->name('ticket.download');

Route::get('/tickets', function () {

    $tickets = Ticket::all();

    return view('tickets', compact('tickets'));
})->middleware('auth')->name('tickets');
require __DIR__ . '/auth.php';
