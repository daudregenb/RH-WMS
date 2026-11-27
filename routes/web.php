<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchaseController;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $totalSku = Item::count();
    $totalStock = (int) Item::sum('current_stock');
    $pendingPo = PurchaseOrder::where('status', 'ordered')->count();

    $lowStockItems = Item::whereColumn('current_stock', '<=', 'min_stock')
        ->orderBy('current_stock')
        ->get();

    $recentMovements = StockMovement::with('item')
        ->latest('movement_date')
        ->latest('id')
        ->take(10)
        ->get();

    return view('wms.dashboard', compact(
        'totalSku',
        'totalStock',
        'pendingPo',
        'lowStockItems',
        'recentMovements'
    ));
})->name('dashboard');

Route::prefix('purchase')->name('purchase.')->group(function () {
    Route::get('/po', [PurchaseController::class, 'poIndex'])->name('po.index');
    Route::post('/po', [PurchaseController::class, 'poStore'])->name('po.store');

    Route::get('/receipt', [PurchaseController::class, 'receiptIndex'])->name('receipt.index');
    Route::post('/receipt/{id}', [PurchaseController::class, 'receiveStore'])->name('receipt.store');
});

Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/master', [InventoryController::class, 'masterIndex'])->name('master.index');
    Route::post('/master', [InventoryController::class, 'masterStore'])->name('master.store');
    Route::put('/master/{id}', [InventoryController::class, 'masterUpdate'])->name('master.update');
    Route::delete('/master/{id}', [InventoryController::class, 'masterDestroy'])->name('master.destroy');

    Route::get('/inbound', [InventoryController::class, 'inboundIndex'])->name('inbound.index');
    Route::post('/inbound', [InventoryController::class, 'inboundStore'])->name('inbound.store');

    Route::get('/outbound', [InventoryController::class, 'outboundIndex'])->name('outbound.index');
    Route::post('/outbound', [InventoryController::class, 'outboundStore'])->name('outbound.store');

    Route::get('/stock', [InventoryController::class, 'stockIndex'])->name('stock.index');

    Route::get('/opname', [InventoryController::class, 'opnameIndex'])->name('opname.index');
    Route::post('/opname', [InventoryController::class, 'opnameStore'])->name('opname.store');
});