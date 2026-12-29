<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\EditProfile;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // Laravel 13 mengganti nama middleware CSRF menjadi PreventRequestForgery;
        // Laravel 11/12 masih memakai ValidateCsrfToken.
        $csrf = class_exists(PreventRequestForgery::class)
            ? PreventRequestForgery::class
            : ValidateCsrfToken::class;

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            // Tombol "Masuk dengan Google"; tampil hanya bila GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET terisi.
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => filled(config('services.google.client_id')) && filled(config('services.google.client_secret'))
                    ? view('filament.google-login')->render()
                    : '',
            )
            ->brandName('Kotagede Silver')
            ->profile(EditProfile::class, isSimple: false)
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                NavigationGroup::make('Toko'),
                NavigationGroup::make('Isi situs'),
                NavigationGroup::make('Pengaturan'),
            ])
            // Tombol besar "Lihat situs" selalu ada di bilah atas, di samping menu pengguna.
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => '<a href="'.e(url('/')).'" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:.4rem;padding:.4rem .8rem;margin-right:.5rem;border:1px solid var(--primary-600);border-radius:.5rem;color:var(--primary-600);font-weight:600;font-size:.875rem;text-decoration:none">Lihat situs ↗</a>',
            )
            ->colors([
                'primary' => Color::generatePalette('#b8892e'), // emas, senada dengan situs
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->pages([
                Dashboard::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                $csrf,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
