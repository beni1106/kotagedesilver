<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Login Google khusus admin. Tidak ada pendaftaran umum: akun hanya dibuat/dipakai
 * bila email Google terverifikasi dan terdaftar di ADMIN_EMAILS.
 */
class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        abort_unless($this->configured(), 404);

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless($this->configured(), 404);

        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return $this->deny('Login Google gagal. Silakan coba lagi.');
        }

        $email = Str::lower(trim((string) $google->getEmail()));
        $verified = filter_var($google->user['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        // Tertutup secara default: email harus terverifikasi Google DAN ada di ADMIN_EMAILS.
        if ($email === '' || ! $verified || ! User::isAdminEmail($email)) {
            Log::warning('Login Google admin ditolak.', ['alasan' => ! $verified ? 'email_belum_terverifikasi' : 'tidak_terdaftar']);

            return $this->deny('Akun Google ini tidak punya akses admin.');
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => $google->getName() ?: $email, 'password' => Str::random(64)],
        );

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(Filament::getPanel('admin')->getUrl());
    }

    private function configured(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    private function deny(string $message): RedirectResponse
    {
        Notification::make()->title($message)->danger()->send();

        return redirect(Filament::getPanel('admin')->getLoginUrl());
    }
}
