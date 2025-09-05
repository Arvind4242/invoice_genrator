<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Public Routes (No Login Required)
|--------------------------------------------------------------------------
*/

// Show login page
Route::get('/', [UserController::class, 'index'])->name('login');

// Handle login
Route::post('/', [UserController::class, 'login'])->name('login.post');

// Logout (POST request)
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// Optional: forgot password (implement in UserController if needed)
// Route::post('/forgot', [UserController::class, 'forgot'])->name('password.request');


/*
|--------------------------------------------------------------------------
| Protected Routes (Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/welcome', [UserController::class, 'welcome'])->name('dashboard');
    Route::resource('invoice', InvoiceController::class)->except(['show']);
    
    Route::get('/invoice/{id}/view', [InvoiceController::class, 'view'])->name('invoice.view');
    Route::get('invoice/{id}/download', [InvoiceController::class, 'downloadInvoice'])->name('invoice.download');

});
