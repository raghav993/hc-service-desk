

<?php

use App\Http\Controllers\indore\call_log_mgm\ChatController;


// authenticted routes for hc-helpdesk-chat

Route::middleware(['auth'])->group(function () {
  Route::get('/hc-helpdesk-chat', [ChatController::class, 'whatsappChat'])->name('whatsappChat');
  Route::get('/get-case-messages/{fil_no}', [ChatController::class, 'getMessages']);
  Route::post('/send-message', [ChatController::class, 'sendMessage']);

  Route::post('/hc-under-process', [ChatController::class, 'under_process'])->name('under_process');
  Route::post('/hc-close-call', [ChatController::class, 'close_remark'])->name('close_remark');
  Route::post('/hc-ao-feedbak', [ChatController::class, 'ao_feed_back'])->name('ao_feed_back');
  Route::post('/hc-general-chat', [ChatController::class, 'general_chat'])->name('general_chat');
  Route::get('/hc-chatlist-filter', [ChatController::class, 'chatlist_filter'])->name('chatlist_filter');
});

// include_once __DIR__ . '/routes/cartridge_routes.php';