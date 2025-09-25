<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\TenantController as AdminTenantController;
use App\Http\Controllers\HouseOwner\BuildingController;
use App\Http\Controllers\HouseOwner\FlatController;
use App\Http\Controllers\HouseOwner\BillCategoryController;
use App\Http\Controllers\HouseOwner\BillController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class);
    Route::post('users/{user}/change-role', [AdminUserController::class, 'changeRole'])->name('users.change-role');
    Route::resource('tenants', AdminTenantController::class);
    Route::get('tenants/buildings/{building}/flats', [AdminTenantController::class, 'getFlats'])
        ->name('tenants.get-flats');
    Route::get('dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
    Route::resource('buildings', App\Http\Controllers\Admin\BuildingController::class);
});

Route::middleware(['auth', 'role:house_owner'])->prefix('house-owner')->name('house-owner.')->group(function () {
    Route::resource('buildings', BuildingController::class);
    Route::resource('flats', FlatController::class);
    Route::resource('bill-categories', BillCategoryController::class);
    Route::resource('bills', BillController::class);
    Route::patch('bills/{bill}/mark-paid', [BillController::class, 'markAsPaid'])->name('bills.mark-paid');
});

Route::middleware(['auth', 'role:tenant'])->prefix('tenant')->name('tenant.')->group(function () {
    Route::get('bills', [App\Http\Controllers\Tenant\BillController::class, 'index'])->name('bills.index');
    Route::get('bills/{bill}', [App\Http\Controllers\Tenant\BillController::class, 'show'])->name('bills.show');
    Route::patch('bills/{bill}/pay', [App\Http\Controllers\Tenant\BillController::class, 'markAsPaid'])->name('bills.pay'); // NEW
    Route::get('profile', [App\Http\Controllers\Tenant\ProfileController::class, 'index'])->name('profile');
});

require __DIR__ . '/auth.php';
