<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // User Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inventory, Sales and CRM Module
    Route::resource('product', ProductController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('customer', CustomerController::class);

    Route::resource('employee', EmployeeController::class);

    Route::resource('branch', BranchController::class);

    Route::resource('sale', SaleController::class);

});

require __DIR__ . '/auth.php';