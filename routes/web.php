<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('clients/trashed', [ClientController::class, 'trashed'])->name('clients.trashed');
Route::resource('clients', ClientController::class);
Route::get('/invoices/filter', [InvoicesController::class, 'filter'])->name('invoices.filter');
// DELETE route to delete an invoice by ID
Route::delete('/invoices/{id}', [InvoicesController::class, 'destroy']);

Route::resource('invoices', InvoicesController::class);

require __DIR__.'/auth.php';
