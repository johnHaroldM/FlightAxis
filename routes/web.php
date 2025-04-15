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

Route::get('/load-invoice-modal', [InvoicesController::class, 'create']);


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('clients/trashed', [ClientController::class, 'trashed'])->name('clients.trashed');
Route::resource('clients', ClientController::class);
Route::get('/invoices/filter', [InvoicesController::class, 'filter'])->name('invoices.filter');
// DELETE route to delete an invoice by ID

Route::get('/invoices/deleted', [InvoicesController::class, 'getDeletedInvoices'])->name('invoices.deleted');

// Route to restore a deleted invoice
Route::post('/invoices/{id}/restore', [InvoicesController::class, 'restore'])->name('invoices.restore');
Route::get('/filter-invoices', [InvoicesController::class, 'filterInvoices']);

Route::delete('/invoices/{id}', [InvoicesController::class, 'destroy']);
Route::put('/invoices/{id}/status', [InvoicesController::class, 'updateStatus'])->name('invoices.updateStatus');
Route::post('/save-receipt', [InvoicesController::class, 'storeReceipt'])->name('receipt.store');
Route::get('/generate-pdf/{receiptId}', [InvoicesController::class, 'generatePDF']);
Route::get('/invoices/pdf/{id}', [InvoicesController::class, 'getPdf'])->name('invoice.view');


Route::resource('invoices', InvoicesController::class);

require __DIR__.'/auth.php';
