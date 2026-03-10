

<?php

use App\Http\Controllers\indore\cartridge\TonerController;
use App\Http\Controllers\indore\cartridge\TonerStockController;

// authenticted routes for cartridge

Route::middleware(['auth'])->group(function () {
  Route::get('/toner-dashboard', [TonerController::class, 'tonerDashboard'])->name('toner-dashboard');
  Route::get('/cartridge-ticket', [TonerController::class, 'cartridgeTicketForm'])->name('cartridge-ticket');
  Route::post('/cartridge-ticket', [TonerController::class, 'cartridgeTicketStore'])->name('cartridge-ticket.store');
  Route::get('/toner/requests', [TonerController::class, 'tonerRequests'])->name('toner-requests');
  Route::get('/toner/closed-requests', [TonerController::class, 'tonerClosedRequests'])->name('toner-closed-requests');
  Route::post('/toner/requests-assign', [TonerController::class, 'tonerRequestsAssign'])->name('toner-requests-assign');


  Route::get('/toners', [TonerStockController::class, 'AllToners'])->name('toners');
  Route::get('/add-toner', [TonerStockController::class, 'addToner'])->name('add-toner');
  Route::post('/store-toner', [TonerStockController::class, 'storeToner'])->name('store-toner');
  Route::get('/edit-toner/{toner_id}', [TonerStockController::class, 'editToner'])->name('edit-toner');
  Route::post('/update-toner/{toner_id}', [TonerStockController::class, 'updateToner'])->name('update-toner');
  Route::delete('/delete-toner/{id}', [TonerStockController::class, 'destroy'])->name('delete-toner');


});
