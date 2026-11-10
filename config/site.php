<?php

/*
| Nilai bawaan situs yang dipakai bila pengaturan di admin (Situs > Pengaturan Situs) belum diisi.
| Yang diubah pemilik toko sehari-hari tetap lewat admin; file ini hanya cadangan.
*/
return [

    'whatsapp' => env('SITE_WHATSAPP', '6285224542593'),

    'company' => 'UD. LA Silver',

    'couriers' => 'JNE · TIKI',

    'address' => 'Jl. Mondorakan No. 3, Kotagede, Yogyakarta',

    // Untuk data terstruktur Google (schema.org)
    'street_address' => 'Jl. Mondorakan No. 3, Kotagede',
    'locality' => 'Yogyakarta',

    // Dipakai bila pengaturan "Rekening bank" di admin kosong
    'banks' => ['BCA', 'BRI', 'Mandiri'],

];
