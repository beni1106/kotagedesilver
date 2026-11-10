# Perbaikan Paket 4: dropdown "Urutkan" masih memakai onchange inline

Test NoInlineScriptsTest menemukan `onchange="this.form.submit()"` di resources/views/catalog.blade.php
(dropdown Urutkan). Atribut itu akan diblokir CSP bila `SECURITY_CSP=enforce`, sehingga dropdown berhenti bekerja.
Atribut diganti `data-auto-submit`, dan resources/js/app.js mengirim form saat pilihan berubah.
Pencarian saya sebelumnya hanya mencari `onerror`; kali ini seluruh views diperiksa dengan pola `\son[a-z]+\s*=`
dan tidak ada atribut event inline yang tersisa.

Pasang: timpa 2 file, lalu `npm run build && php artisan optimize:clear && php artisan test`.
Cek manual: di /katalog ubah dropdown Urutkan; halaman harus langsung memuat ulang dengan urutan baru.
