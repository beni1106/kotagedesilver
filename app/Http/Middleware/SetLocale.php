<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menetapkan bahasa halaman publik dari parameter rute: id (default) atau en.
 * Dipakai di routes/web.php sebagai SetLocale::class.':en'.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = 'id'): Response
    {
        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        // Kunci terjemahan situs ini berbahasa Indonesia dan hanya ada lang/en.json (tidak ada id.json).
        // Bila fallback_locale = en (bawaan Laravel/.env.example), halaman Indonesia jatuh ke en.json
        // dan tampil berbahasa Inggris. Fallback harus "id" agar teks yang belum diterjemahkan tetap Indonesia.
        app()->setFallbackLocale('id');

        return $next($request);
    }
}
