<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute yang butuh session (grup middleware "web")
|--------------------------------------------------------------------------
| Halaman publik ada di routes/public.php (tanpa session). Di sini hanya
| login Google untuk admin: Socialite menyimpan "state" di session.
| Tidak ada pendaftaran umum: callback hanya menerima email yang terdaftar
| di ADMIN_EMAILS (lihat config/admin.php).
*/
Route::middleware('throttle:20,1')->group(function () {
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});
