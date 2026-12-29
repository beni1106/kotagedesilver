/*
 * Gerbang layar loading beranda. Berkas kecil ini sengaja terpisah dan dimuat sinkron di <head>, sebelum CSS dan sebelum paint pertama,
 * supaya keputusan "tampilkan layar loading atau tidak" sudah ada saat halaman pertama kali digambar (tanpa kedipan).
 * Tidak memakai skrip inline karena Content-Security-Policy melarangnya.
 *
 *  - Layar loading hanya tampil sekali per sesi tab: kunjungan berikutnya langsung masuk (aset sudah di cache).
 *  - Tidak tampil bila pengunjung memakai prefers-reduced-motion, atau penyimpanan sesi diblokir.
 *  - Jaring pengaman: bagaimanapun juga, kelas dilepas setelah 9 detik agar situs tidak pernah macet di layar loading
 *    (misalnya bila berkas JavaScript utama gagal dimuat).
 * Yang melepas kelas dalam keadaan normal adalah resources/js/preloader.js.
 */
(function () {
    var root = document.documentElement;
    try {
        if (window.sessionStorage.getItem('ks-preloaded') === '1') return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    } catch (e) {
        return;
    }
    root.classList.add('ks-preload');
    window.setTimeout(function () {
        root.classList.remove('ks-preload');
    }, 9000);
})();
