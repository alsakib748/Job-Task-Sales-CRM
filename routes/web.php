<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\CRMController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\KPIController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // User Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inventory, Sales and CRM Module
    Route::resource('product', ProductController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('branch', BranchController::class);

    Route::resource('employee', EmployeeController::class);

    Route::resource('customer', CustomerController::class);

    Route::resource('inventory', InventoryController::class);

    Route::resource('sale', SaleController::class);
    Route::get('/check-stock', [SaleController::class, 'checkStock'])->name('check.stock');

    Route::prefix('crm')->name('crm.')->group(function () {
        // Lost Customers
        Route::get('/lost-customers', [CRMController::class, 'lostCustomers'])->name('lost.customers');
        Route::post('/lost-customers/mark-lost', [CRMController::class, 'markLost'])->name('lost.mark');

        // Assignments
        Route::get('/assignments', [CRMController::class, 'assignments'])->name('assignments');
        Route::get('/assignments/create', [CRMController::class, 'createAssignment'])->name('assignments.create');
        Route::post('/assignments', [CRMController::class, 'storeAssignment'])->name('assignments.store');
    });

    Route::get('/kpi', [KPIController::class, 'index'])->name('kpi.index');

    Route::resource('promotion', PromotionController::class)->only(['index', 'create', 'store']);

});

require __DIR__ . '/auth.php';
