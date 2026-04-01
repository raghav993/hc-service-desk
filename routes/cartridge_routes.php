

<?php

use App\Http\Controllers\indore\cartridge\TonerController;
use App\Http\Controllers\indore\cartridge\TonerStockController;

// authenticted routes for cartridge

Route::middleware(['auth'])->group(function () {
  Route::get('/toner-dashboard', [TonerController::class, 'tonerDashboard'])->name('toner-dashboard');
  Route::get('/cartridge-ticket', [TonerController::class, 'cartridgeTicketForm'])->name('cartridge-ticket');
  Route::post('/cartridge-ticket', [TonerController::class, 'cartridgeTicketStore'])->name('cartridge-ticket.store');
  Route::get('/toner/all-requests', [TonerController::class, 'tonerRequests'])->name('toner-requests');
  Route::get('/toner/closed-requests', [TonerController::class, 'tonerClosedRequests'])->name('toner-closed-requests');
  Route::post('/toner/all-requests-assign', [TonerController::class, 'tonerRequestsAssign'])->name('toner-requests-assign');

  Route::get('/toners', [TonerStockController::class, 'AllToners'])->name('toners');
  Route::get('/add-toner', [TonerStockController::class, 'addToner'])->name('add-toner');
  Route::post('/store-toner', [TonerStockController::class, 'storeToner'])->name('store-toner');
  Route::get('/edit-toner/{toner_id}', [TonerStockController::class, 'editToner'])->name('edit-toner');
  Route::post('/update-toner/{toner_id}', [TonerStockController::class, 'updateToner'])->name('update-toner');
  Route::delete('/delete-toner/{id}', [TonerStockController::class, 'destroy'])->name('delete-toner');

  // user route for closing the requests
  Route::get('/eng-dashboard', [TonerController::class, 'engDhashboard'])->name('eng-dashboard');
  Route::get('/user-dashboard', [TonerController::class, 'userDhashboard'])->name('user-dashboard');
  Route::post('toner/close-call', [TonerController::class, 'tonerRequestClose'])->name('toner.close-call');

  // stock management routes for engineers
  Route::get('/manage-toner-stock', [TonerStockController::class, 'manageStock'])->name('manage-toner-stock');
  Route::get('/all-stock', [TonerStockController::class, 'allStock'])->name('allsStock');
  Route::get('/toner-transactions/{toner_id}', [TonerStockController::class, 'tonerTransactions'])->name('toner-transactions');
  Route::get('/toner-transactions', [TonerStockController::class, 'allTransactions'])->name('toner.transactions');
});
