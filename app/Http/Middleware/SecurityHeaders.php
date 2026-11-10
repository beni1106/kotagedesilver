<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan dasar untuk halaman publik.
 *
 * CSP tidak dipasang di /admin dan /livewire: Filament dan Livewire memakai skrip inline dan eval,
 * sehingga kebijakan ketat di sana akan merusak panel admin.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
        ];

        if ($request->isSecure() && app()->isProduction()) {
            $headers['Strict-Transport-Security'] = 'max-age='.config('security.hsts_max_age');
        }

        foreach ($headers as $name => $value) {
            if (! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        $this->applyContentSecurityPolicy($request, $response);

        return $response;
    }

    private function applyContentSecurityPolicy(Request $request, Response $response): void
    {
        $mode = config('security.csp');

        if (! in_array($mode, ['report-only', 'enforce'], true)) {
            return;
        }

        if ($request->is('admin', 'admin/*', 'livewire', 'livewire/*', 'auth/*')) {
            return;
        }

        $name = $mode === 'enforce' ? 'Content-Security-Policy' : 'Content-Security-Policy-Report-Only';

        if (! $response->headers->has($name)) {
            $response->headers->set($name, self::policy());
        }
    }

    /** Sumber yang dipakai situs: aset sendiri (termasuk font) dan foto produk (boleh dari CDN/HTTPS). */
    public static function policy(): string
    {
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self'",
            "style-src 'self'",
            // Rata teks (text-align) dari editor Artikel/Halaman memakai atribut style; hanya itu yang lolos penyaring.
            "style-src-attr 'unsafe-inline'",
            "font-src 'self'",
            "img-src 'self' data: https:",
            "connect-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);
    }
}
