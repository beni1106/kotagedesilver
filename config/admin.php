<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Email admin
    |--------------------------------------------------------------------------
    |
    | Hanya akun dengan email di daftar ini yang boleh membuka /admin, baik
    | lewat Google maupun email + kata sandi. Diisi di .env, dipisah koma:
    |
    |     ADMIN_EMAILS=pemilik@gmail.com,staf@gmail.com
    |
    | Bila kosong, tidak ada yang bisa masuk ke /admin (tertutup secara default).
    |
    */

    'emails' => array_values(array_filter(array_map(
        fn (string $email) => strtolower(trim($email)),
        explode(',', (string) env('ADMIN_EMAILS', '')),
    ))),

];
