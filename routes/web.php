<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// صفحه اصلی
Route::get('/', function () {
    return view('welcome');
});

// داشبورد (فقط کاربران احراز هویت شده)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// پروفایل کاربر
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ----------------------------
// Resource Routes با Role/Permission Middleware
// ----------------------------
Route::middleware(['auth'])->group(function () {

    // Customers
    Route::resource('customers', CustomerController::class)->middleware([
        'index' => 'permission:view customers',
        'create' => 'permission:create customers',
        'store' => 'permission:create customers',
        'edit' => 'permission:edit customers',
        'update' => 'permission:edit customers',
        'destroy' => 'permission:delete customers',
        'show' => 'permission:view customers',
    ]);

    // Orders
    Route::resource('orders', OrderController::class)->middleware([
        'index' => 'permission:view orders',
        'create' => 'permission:create orders',
        'store' => 'permission:create orders',
        'edit' => 'permission:edit orders',
        'update' => 'permission:edit orders',
        'destroy' => 'permission:delete orders',
        'show' => 'permission:view orders',
    ]);

    // Suppliers
    Route::resource('suppliers', SupplierController::class)->middleware([
        'index' => 'permission:view suppliers',
        'create' => 'permission:create suppliers',
        'store' => 'permission:create suppliers',
        'edit' => 'permission:edit suppliers',
        'update' => 'permission:edit suppliers',
        'destroy' => 'permission:delete suppliers',
        'show' => 'permission:view suppliers',
    ]);

    // Products
    Route::resource('products', ProductController::class)->middleware([
        'index' => 'permission:view products',
        'create' => 'permission:create products',
        'store' => 'permission:create products',
        'edit' => 'permission:edit products',
        'update' => 'permission:edit products',
        'destroy' => 'permission:delete products',
        'show' => 'permission:view products',
    ]);

    // Users
    Route::resource('users', UserController::class)->middleware([
        'index' => 'permission:view users',
        'create' => 'permission:create users',
        'store' => 'permission:create users',
        'edit' => 'permission:edit users',
        'update' => 'permission:edit users',
        'destroy' => 'permission:delete users',
        'show' => 'permission:view users',
    ]);

    // Expenses
    Route::resource('expenses', ExpenseController::class)->middleware([
        'index' => 'permission:view expenses',
        'create' => 'permission:create expenses',
        'store' => 'permission:create expenses',
        'edit' => 'permission:edit expenses',
        'update' => 'permission:edit expenses',
        'destroy' => 'permission:delete expenses',
        'show' => 'permission:view expenses',
    ]);

    // Inventory
    Route::resource('inventory', InventoryController::class)->middleware([
        'index' => 'permission:view inventory',
        'create' => 'permission:create inventory',
        'store' => 'permission:create inventory',
        'edit' => 'permission:edit inventory',
        'update' => 'permission:edit inventory',
        'destroy' => 'permission:delete inventory',
        'show' => 'permission:view inventory',
    ]);
});

require __DIR__.'/auth.php';
