<?php

return [

    /*
    | Content-Security-Policy untuk halaman publik.
    |   report-only : hanya mencatat pelanggaran di konsol browser (DevTools), tidak memblokir apa pun. (bawaan)
    |   enforce     : memblokir sumber yang tidak diizinkan. Aktifkan hanya setelah konsol bersih dari laporan.
    |   off         : tidak mengirim CSP.
    */
    'csp' => env('SECURITY_CSP', 'report-only'),

    // HSTS hanya dikirim di produksi lewat HTTPS. 15552000 detik = 180 hari.
    'hsts_max_age' => (int) env('SECURITY_HSTS_MAX_AGE', 15552000),

];
