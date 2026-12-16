<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeddingController;

Route::get('/{url_slug}', [WeddingController::class, 'show'])->name('invitation.show');

Route::post('/{url_slug}/kirim-ucapan', [WeddingController::class, 'storeWish'])->name('wishes.store');

Route::get('/migrate-db', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate --force');
    return 'Migrasi sukses!';
});