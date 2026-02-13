<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\SyncStatusController;
use App\Http\Controllers\SettingsController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ✅ Protect ALL UI pages
Route::middleware(['auth'])->group(function () {

    // Main UI Pages
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/update-stock', [InventoryController::class, 'updateStock'])->name('inventory.updateStock');

    Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
    Route::get('/branches/{branch}', [BranchController::class, 'show'])->name('branches.show');

    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');

    Route::get('/sync-status', [SyncStatusController::class, 'index'])->name('sync.index');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'store'])->name('settings.store');

    // Breeze Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Forecast Module
    Route::get('/forecast', [\App\Http\Controllers\ForecastController::class, 'index'])->name('forecast.index');

    // Purchase Orders
    Route::get('/purchase-orders', [\App\Http\Controllers\PurchaseOrderController::class, 'index'])->name('po.index');
    Route::get('/purchase-orders/create', [\App\Http\Controllers\PurchaseOrderController::class, 'create'])->name('po.create');
    Route::post('/purchase-orders', [\App\Http\Controllers\PurchaseOrderController::class, 'store'])->name('po.store');
    Route::get('/purchase-orders/{po}', [\App\Http\Controllers\PurchaseOrderController::class, 'show'])->name('po.show');
    Route::post('/purchase-orders/{po}/delete', [\App\Http\Controllers\PurchaseOrderController::class, 'delete'])->name('po.delete');
    Route::post('/purchase-orders/{po}/remove-item', [\App\Http\Controllers\PurchaseOrderController::class, 'removeItem'])->name('po.removeItem');

    // Inventory Adjust Stock (inline form in inventory grid)
    Route::post('/inventory/adjust-stock', [InventoryController::class, 'adjustStock'])->name('inventory.adjustStock');

    // Inventory Transfer Stock (inline form in inventory grid)
    Route::post('/inventory/transfer', [InventoryController::class, 'transferStock'])->name('inventory.transfer');

});

require __DIR__ . '/auth.php';
