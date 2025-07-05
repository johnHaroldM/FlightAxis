<?php

use App\Http\Controllers\Activity;
use App\Http\Controllers\Announcement;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyAddressController;
use App\Http\Controllers\CsvImportExportController;
use App\Http\Controllers\GeneralExpenseController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\UserUpdateRoleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserCredentials;
use App\Models\User;
use Illuminate\Support\Facades\Log;
Route::get('/test', function () {
    return 'Laravel routing is working!';
});


Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/load-invoice-modal', [InvoicesController::class, 'create'])->name('create.invoice');
Route::get('/create/invoice/{task_id}', [InvoicesController::class, 'Modalcreate'])->name('create.modal.invoice');

Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/send-verification-otp', [ProfileController::class, 'sendEmailVerificationOtp'])
        ->name('profile.send-verification-otp');
    Route::post('/profile/verify-email-otp', [ProfileController::class, 'verifyEmailWithOtp'])
        ->name('profile.verify-email-otp');
    // Client Routes
    Route::get('clients/trashed', [ClientController::class, 'trashed'])->name('clients.trashed');
    Route::resource('clients', ClientController::class);
    
    // Invoice Routes
    Route::get('/invoices/filter', [InvoicesController::class, 'filter'])->name('invoices.filter');
    Route::get('/invoices/deleted', [InvoicesController::class, 'getDeletedInvoices'])->name('invoices.deleted');
    Route::post('/invoices/{id}/restore', [InvoicesController::class, 'restore'])->name('invoices.restore');
    Route::get('/filter-invoices', [InvoicesController::class, 'filterInvoices']);
    Route::delete('/invoices/{id}', [InvoicesController::class, 'destroy']);
    Route::put('/invoices/{id}/status', [InvoicesController::class, 'updateStatus'])->name('invoices.updateStatus');
    Route::post('/save-receipt', [InvoicesController::class, 'storeReceipt'])->name('receipt.store');
    Route::get('/generate-pdf/{receiptId}', [InvoicesController::class, 'generatePDF']);
    Route::get('/invoices/pdf/{id}', [InvoicesController::class, 'getPdf'])->name('invoice.view');
    Route::resource('invoices', InvoicesController::class);
    Route::post('/invoices/{id}/update-gross-month', [InvoicesController::class, 'updateGrossMonth'])->name('invoices.updateGrossMonth');
    // CSV Import/Export Routes
    Route::get('/import-csv', [CsvImportExportController::class, 'showImportForm'])->name('show.import.form');
    Route::post('/import-csv', [CsvImportExportController::class, 'import'])->name('import.csv');
    Route::get('/export-invoices', [CsvImportExportController::class, 'exportInvoices'])->name('export.invoices');
    Route::get('/export-by-client', [CsvImportExportController::class, 'exportByClient'])->name('export.by-client');
    Route::get('/export-receipts', [CsvImportExportController::class, 'exportReceipts'])->name('export.receipts');
    Route::get('/export/by-year', [CsvImportExportController::class, 'exportByYear'])->name('export.by-year');
    Route::get('/export/by-month', [CsvImportExportController::class, 'exportByMonth'])->name('export.by-month');
    Route::get('/employee/my-tasks', [TaskController::class, 'getMyTasks']);
    // routes/api.php
    Route::get('/tasks', [TaskController::class, 'getAvailableTasks']);
    Route::get('/tasks/index', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks/{id}/take', [TaskController::class, 'takeTaskApi']);
    Route::patch('/tasks/{id}/status', [TaskController::class, 'updateTaskStatus']);
    Route::get('/user/permissions', [TaskController::class, 'checkAdminStatus']);
    Route::get('/task/show/{id}', [TaskController::class, 'show']);
     Route::get('/task/show/{id}', [TaskController::class, 'show']);
     Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    //Invoice routes
    Route::get('/employee/my-invoices', [InvoicesController::class, 'getMyInvoices']);
    Route::post('/invoices/{id}/expenses', [InvoicesController::class, 'updateExpenses']);

     //Announcement routes
    Route::get('/announcements', [Announcement::class, 'getAnnouncements']);
    
     //Activity routes
    Route::get('/employee/recent-activity', [Activity::class, 'getRecentActivity']);

    // Dashboard Routes
    Route::get('/dashboard/revenue', [DashboardController::class, 'getRevenueData']);
    Route::get('/dashboard/overdue', [DashboardController::class, 'getOverdueInvoices']);
    Route::get('/dashboard/categories', [DashboardController::class, 'getCategoryBreakdown']);
    Route::get('/dashboard/clients', [DashboardController::class, 'getTopClients']);
    Route::get('/dashboard/recent', [DashboardController::class, 'getRecentInvoices']);
    Route::get('/dashboard/all', [DashboardController::class, 'getDashboardData']);
    Route::get('/dashboard/revenue-data', [DashboardController::class, 'RevenueData']);
    Route::get('/revenue-analysis', [DashboardController::class, 'showAnalysis'])->name('revenue.analysis');
    Route::get('/invoices/month/{month}', [DashboardController::class, 'showInvoicesByMonth'])->name('invoices.month');
    Route::get('/services-breakdown', [DashboardController::class, 'showServicesBreakdown'])->name('services.breakdown');
    Route::get('/api/services-breakdown', [DashboardController::class, 'getCategoryBreakdown'])->name('services.breakdown');
    Route::resource('bank-accounts', BankAccountController::class);



// Soft delete PDF file
    Route::delete('/pdf/{receiptFileId}/delete', [InvoicesController::class, 'deletePDF'])->name('pdf.delete');

    // Restore soft deleted PDF file
    Route::post('/pdf/{receiptFileId}/restore', [InvoicesController::class, 'restorePDF'])->name('pdf.restore');

    // Permanently delete PDF file
    Route::delete('/pdf/{receiptFileId}/force-delete', [InvoicesController::class, 'forceDeletePDF'])->name('pdf.force-delete');

    // Get all PDFs including trashed ones
    Route::get('/pdf/all/{receiptId}', [InvoicesController::class, 'getAllPDFs'])->name('pdf.all');
    Route::delete('/pdf/bulk-delete', [InvoicesController::class, 'bulkDeletePDFs'])->name('pdf.bulk-delete');
    Route::delete('/pdf/empty-trash', [InvoicesController::class, 'emptyTrash'])->name('pdf.empty-trash');
    // Get only trashed PDFs
    Route::get('/pdf/trashed/{receiptId}', [InvoicesController::class, 'getTrashedPDFs'])->name('pdf.trashed');
    
});

Route::middleware('admin')->group(function () {
    Route::resource('admin/roles', RoleController::class);
    Route::resource('admin/permissions', PermissionController::class)->only(['index', 'store', 'destroy']);
    Route::get('admin/users', [UserRoleController::class, 'index'])->name('users.index');
    Route::post('admin/users/{id}/update-role', [UserRoleController::class, 'update'])->name('users.updateRole');
    Route::resource('tasks', TaskController::class);
    Route::get('/api/clients', [DashboardController::class, 'getClients']);
    Route::get('/api/clients/{clientId}/invoice-status', [DashboardController::class, 'getClientInvoiceStatus']);
    Route::resource('company-addresses', CompanyAddressController::class);
    Route::get('/users', [UserUpdateRoleController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [UserUpdateRoleController::class, 'updateRole'])->name('users.update.role');
    Route::get('/users/create', [UserUpdateRoleController::class, 'create'])->name('users.create');
    Route::post('/users', [UserUpdateRoleController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserUpdateRoleController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserUpdateRoleController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserUpdateRoleController::class, 'destroy'])->name('users.destroy');
  Route::post('clients/{id}/restore', [ClientController::class, 'restore'])->name('clients.restore');

    
    // Restore all trashed clients
    Route::post('restore-all', [ClientController::class, 'restoreAll'])->name('clients.restore-all');
    
    // Your existing trashed route
    Route::get('trashed', [ClientController::class, 'trashed'])->name('clients.trashed');
    Route::delete('clients/trashed/{id}', [ClientController::class, 'forceDelete'])->name('clients.forceDelete');
    Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

    // AJAX routes
    Route::put('/users/{user}/role', [UserUpdateRoleController::class, 'updateRole'])->name('users.update-role');
    Route::get('/users/generate-password', [UserUpdateRoleController::class, 'generatePassword'])->name('users.generate-password');
    Route::resource('expenses', GeneralExpenseController::class);
    Route::get('/users/{user}/activities', [Activity::class, 'userActivities'])->name('users.activities');
    // JSON endpoint for infinite scroll
    Route::get('/users/{user}/activities/json', [Activity::class, 'getUserActivitiesJson'])->name('users.activities.json');

});

require __DIR__.'/auth.php';
