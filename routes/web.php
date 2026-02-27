<?php

use App\Http\Controllers\ColocationController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [ColocationController::class, 'index'])->name('dashboard');

    Route::post('/colocations', [ColocationController::class, 'store'])->name('colocations.store');
    Route::get('/colocations/{id}/edit', [ColocationController::class, 'edit'])->name('colocations.edit');
    Route::put('/colocations/{id}', [ColocationController::class, 'update'])->name('colocations.update');
    Route::post('/colocations/{id}/cancel', [ColocationController::class, 'cancel'])->name('colocations.cancel');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/colocations/{id}/invite', [ColocationController::class, 'invite'])->name('colocations.invite');
    Route::get('/colocations/{id}/join', [ColocationController::class, 'join'])->name('colocations.join');
    Route::post('/colocations/{id}/leave', [ColocationController::class, 'leave'])->name('colocations.leave');
    Route::delete('/colocations/{id}/members/{user}', [ColocationController::class, 'removeMember'])->name('colocations.remove');

    // Expense routes
    Route::get('/colocations/{id}/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/colocations/{id}/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/colocations/{id}/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/colocations/{id}/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/colocations/{id}/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/colocations/{id}/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // Payment routes
    Route::get('/colocations/{id}/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/colocations/{id}/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/colocations/{id}/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/colocations/{id}/payments/settlements', [PaymentController::class, 'settlements'])->name('payments.settlements');
    Route::post('/colocations/{id}/payments/settlements', [PaymentController::class, 'processSettlement'])->name('payments.processSettlement');
});

// Public route for accepting invitations (no auth required)
Route::get('/invite/accept/{token}', [ColocationController::class, 'acceptInvitation'])->name('invitations.accept');

Route::get('/admin-settings', function () {
    return "Welcome to admin dashboard";
})->middleware(['auth', 'admin']);

require __DIR__ . '/auth.php';
