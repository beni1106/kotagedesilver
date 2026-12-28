/*
 * Layar loading beranda (preloader). Gerbangnya ada di public/js/preload-gate.js, yang memasang kelas `ks-preload` di <html>
 * sebelum paint pertama. Di sini kita:
 *  1. memutar siklus di dalam lingkaran: nama "Kotagede Silver" 1 detik -> kereta kuda 1 detik -> nama -> ... berulang,
 *  2. menunggu aset PENTING saja (font, foto kereta hero, tekstur batik, dan event load), bukan seluruh isi situs;
 *     foto produk di bawah layar tetap dimuat malas (lazy) seperti biasa,
 *  3. membuka layar dengan animasi, lalu melepas kelas `ks-preload` sehingga animasi masuk hero mulai dari awal.
 * Batas: tampil minimal MIN_MS (agar pergantian nama -> kereta sempat terlihat) dan maksimal MAX_MS (jaringan lambat tidak menahan pengunjung).
 */
import { gsap } from 'gsap';

const MIN_MS = 1800;
const MAX_MS = 5000;
const HOLD = 1; // detik per wajah (nama atau kereta)
const FADE = 0.4;

const root = document.documentElement;

/** Selesai bila gambar sudah dimuat dan di-decode (siap digambar tanpa patah). Tidak pernah menolak. */
const imageReady = (img) => {
    if (!img) return Promise.resolve();
    const decoded = typeof img.decode === 'function' ? img.decode() : null;
    if (decoded) return decoded.catch(() => {});
    return img.complete ? Promise.resolve() : new Promise((resolve) => ['load', 'error'].forEach((e) => img.addEventListener(e, resolve, { once: true })));
};

const urlReady = (src) =>
    new Promise((resolve) => {
        const img = new Image();
        img.onload = img.onerror = () => resolve();
        img.src = src;
    });

/** Daftar pekerjaan yang ditunggu. Tiap item mengembalikan Promise yang selalu terselesaikan. */
const criticalTasks = () => [
    document.fonts?.ready ?? Promise.resolve(),
    ...[...document.querySelectorAll('[data-carriage-hero] img')].map(imageReady),
    urlReady('/images/batik/kawung.svg'),
    document.readyState === 'complete' ? Promise.resolve() : new Promise((resolve) => window.addEventListener('load', () => resolve(), { once: true })),
];

/**
 * @param {{ onOpen?: () => void }} options  onOpen dipanggil saat layar mulai terbuka (lepas kunci scroll, hitung ulang pemicu).
 */
export function initPreloader({ onOpen } = {}) {
    const overlay = document.querySelector('[data-preloader]');
    if (!overlay || !root.classList.contains('ks-preload')) {
        overlay?.remove();
        return;
    }

    const arc = overlay.querySelector('[data-pre-arc]');
    const name = overlay.querySelector('[data-pre-name]');
    const ride = overlay.querySelector('[data-pre-ride]');
    const rideImg = overlay.querySelector('[data-pre-img]');
    const orb = overlay.querySelector('.ks-pre-orb');
    const started = performance.now();

    // --- Kemajuan: cincin terisi setiap satu pekerjaan selesai ---
    const progress = { p: 0.08 };
    const paint = () => arc.style.setProperty('stroke-dashoffset', String(100 - progress.p * 100));
    paint();
    const setProgress = (value, duration = 0.5) => gsap.to(progress, { p: value, duration, ease: 'power2.out', onUpdate: paint, overwrite: true });

    // --- Siklus nama <-> kereta (kereta baru dipakai bila fotonya sudah siap; kalau gagal, nama saja) ---
    gsap.set(ride, { opacity: 0 });
    let cycle = null;
    const startCycle = () => {
        if (cycle || !rideImg || rideImg.naturalWidth === 0) return;
        // Jadwal mutlak (detik): nama penuh 0-1, ganti ke kereta 1-1.5, kereta penuh 1.5-2.5, ganti ke nama 2.5-3, lalu ulang.
        // immediateRender:false wajib pada fromTo, kalau tidak GSAP langsung memakai keadaan awalnya (nama jadi transparan sebelum waktunya).
        const out = { duration: FADE, ease: 'power2.in' };
        const into = { duration: FADE, ease: 'power2.out', immediateRender: false };
        cycle = gsap.timeline({ repeat: -1 });
        cycle
            .to(name, { opacity: 0, y: -10, scale: 0.94, ...out }, HOLD)
            .fromTo(ride, { opacity: 0, y: 10, scale: 0.94, x: -8 }, { opacity: 1, y: 0, scale: 1, x: 0, ...into }, HOLD + 0.1)
            .to(ride, { opacity: 0, y: -10, scale: 0.94, x: 8, ...out }, HOLD + FADE + HOLD)
            .fromTo(name, { opacity: 0, y: 10, scale: 0.94 }, { opacity: 1, y: 0, scale: 1, ...into }, HOLD + FADE + HOLD + 0.1)
            .set({}, {}, 2 * (HOLD + FADE)); // panjang satu putaran
    };
    imageReady(rideImg).then(startCycle);

    // --- Menunggu aset penting + batas waktu ---
    const tasks = criticalTasks();
    let done = 0;
    tasks.forEach((task) =>
        Promise.resolve(task).then(() => {
            done += 1;
            setProgress(0.08 + (done / tasks.length) * 0.84);
        }),
    );
    const assets = Promise.all(tasks);
    const minimum = new Promise((resolve) => setTimeout(resolve, Math.max(0, MIN_MS - (performance.now() - started))));
    const maximum = new Promise((resolve) => setTimeout(resolve, MAX_MS));

    Promise.race([Promise.all([assets, minimum]), maximum]).then(open);

    let opened = false;
    function open() {
        if (opened) return;
        opened = true;
        setProgress(1, 0.3);

        gsap.timeline({
            delay: 0.2, // beri cincin waktu menutup penuh
            onComplete: () => {
                cycle?.kill();
                overlay.remove();
                try {
                    window.sessionStorage.setItem('ks-preloaded', '1');
                } catch {
                    /* penyimpanan sesi diblokir: tidak masalah, layar loading hanya tampil lagi di kunjungan berikutnya */
                }
            },
        })
            .to(orb, { scale: 1.12, opacity: 0, duration: 0.45, ease: 'power2.in' })
            .to(overlay, { opacity: 0, duration: 0.7, ease: 'power2.inOut' }, 0.1)
            .add(() => {
                // Saat layar sudah setengah transparan: lepas kunci dan mulai animasi masuk hero
                root.classList.remove('ks-preload');
                onOpen?.();
            }, 0.35);
    }
}
