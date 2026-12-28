/*
 * Mesin gerak situs: Lenis (smooth scroll) + GSAP ScrollTrigger (animasi per section).
 *
 * Prinsip:
 *  - Peningkatan bertahap: tanpa JavaScript atau dengan prefers-reduced-motion, semua isi langsung tampil
 *    dan scroll memakai perilaku bawaan browser.
 *  - Satu "jantung": Lenis digerakkan oleh ticker GSAP, sehingga scroll halus dan ScrollTrigger selalu
 *    membaca posisi yang sama (tidak ada animasi yang tertinggal atau meloncat).
 *  - View tinggal memasang atribut data-*:
 *      data-reveal="up|left|right|scale|fade|clip"   muncul sekali saat masuk layar (data-reveal-delay="0.2")
 *      data-reveal-group (+ data-reveal-item)         anak-anaknya muncul berurutan (stagger)
 *      data-parallax="0.12"                           bergeser pelan mengikuti scroll
 *      data-parallax-img                              foto bergerak lebih lambat dari bingkainya
 *      data-draw                                      garis SVG menggambar diri
 *      data-hero-copy / [data-carriage]               hero beranda (lihat initHero dan initHeroSnap)
 *      data-onboard                                   halaman Cara Belanja, alur onboarding bertahap (lihat initOnboarding)
 */
import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const EASE = 'power3.out';
const reducedQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

export const prefersReducedMotion = () => reducedQuery.matches;

let lenis = null;

/** Scroll halus. Mengembalikan instance Lenis, atau null bila gerak dikurangi. */
function initSmoothScroll() {
    lenis = new Lenis({
        duration: 1.1,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), // expo-out: cepat di awal, mendarat lembut
        smoothWheel: true,
        wheelMultiplier: 0.95,
        syncTouch: false, // sentuhan memakai momentum asli ponsel, itu sudah paling mulus
        allowNestedScroll: true, // carousel dan tabel yang bisa digeser tidak ikut "dibajak"
        anchors: true, // tautan #id ikut meluncur halus
        autoRaf: false,
    });

    if (document.documentElement.classList.contains('ks-preload')) lenis.stop(); // dilepas oleh resumeMotion() saat layar loading terbuka

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    // Menu drawer (ponsel) mengunci scroll halaman: Lenis harus ikut berhenti agar halaman di belakangnya tidak bergerak.
    const drawer = document.getElementById('nav-drawer');
    drawer?.addEventListener('change', () => (drawer.checked ? lenis.stop() : lenis.start()));

    // Kembali dari cache bfcache atau berpindah tab: pastikan tidak ada kunci yang tertinggal.
    window.addEventListener('pageshow', () => {
        // pageshow juga terpicu pada pemuatan pertama: jangan membatalkan kunci selama layar loading beranda masih tampil
        if (!drawer?.checked && !document.documentElement.classList.contains('ks-preload')) lenis.start();
    });

    return lenis;
}

/** Garis kemajuan emas tipis di tepi atas layar. */
function initProgressBar() {
    const bar = document.querySelector('[data-scroll-progress]');
    if (!bar) return;
    gsap.to(bar, {
        scaleX: 1,
        ease: 'none',
        scrollTrigger: { start: 0, end: 'max', scrub: 0.1 }, // Lenis sudah menghaluskan; scrub besar = dua lapis penghalusan
    });
}

const REVEAL_FROM = {
    up: { y: 46 },
    left: { x: -60 },
    right: { x: 60 },
    scale: { y: 28, scale: 0.94 },
    fade: {},
    clip: { clipPath: 'inset(0% 0% 100% 0%)', scale: 1.04 },
};

/**
 * Beri elemen layer GPU sendiri HANYA selama animasinya berjalan. Tanpa ini browser menggambar ulang (raster) elemen di setiap
 * frame saat opacity/posisinya berubah; dengan ini cukup dikomposisi ulang. Dilepas setelah selesai supaya memori layer kembali.
 */
const LAYER = {
    onStart() {
        gsap.set(this.targets(), { willChange: 'transform, opacity' });
    },
    onComplete() {
        gsap.set(this.targets(), { clearProps: 'willChange' });
    },
};

/** Elemen tunggal yang muncul sekali saat masuk layar. */
function initReveals() {
    gsap.utils.toArray('[data-reveal]').forEach((el) => {
        const kind = REVEAL_FROM[el.dataset.reveal] ? el.dataset.reveal : 'up';
        const isClip = kind === 'clip';
        gsap.from(el, {
            opacity: isClip ? 1 : 0,
            ...REVEAL_FROM[kind],
            duration: isClip ? 1.5 : 0.9,
            ease: isClip ? 'power4.inOut' : EASE,
            delay: parseFloat(el.dataset.revealDelay || '0'),
            clearProps: 'transform,opacity,clipPath',
            ...LAYER,
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        });
    });

    // Kelompok: anak-anaknya muncul berurutan, jadi satu section terasa "dikomposisikan", bukan muncul serentak.
    // Total jeda stagger dibatasi (~0,8 dtk) agar carousel 12 kartu tidak menahan layar lama.
    gsap.utils.toArray('[data-reveal-group]').forEach((group) => {
        const items = group.querySelectorAll('[data-reveal-item]');
        const targets = items.length ? items : group.children;
        const each = Math.min(parseFloat(group.dataset.revealStagger || '0.11'), 0.8 / Math.max(1, targets.length - 1));
        gsap.from(targets, {
            opacity: 0,
            y: 36,
            duration: 0.8,
            ease: EASE,
            stagger: each,
            clearProps: 'transform,opacity',
            ...LAYER,
            scrollTrigger: { trigger: group, start: 'top 86%', once: true },
        });
    });
}

/** Parallax: foto bergerak lebih lambat dari bingkainya; elemen lain bergeser pelan. */
function initParallax() {
    gsap.utils.toArray('[data-parallax-img]').forEach((img) => {
        const frame = img.parentElement;
        gsap.fromTo(
            img,
            { yPercent: -7, scale: 1.14 },
            {
                yPercent: 7,
                scale: 1.14,
                ease: 'none',
                scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: true },
            },
        );
    });

    gsap.utils.toArray('[data-parallax]').forEach((el) => {
        const amount = parseFloat(el.dataset.parallax) * 100 || 10;
        gsap.fromTo(
            el,
            { yPercent: -amount },
            {
                yPercent: amount,
                ease: 'none',
                scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true },
            },
        );
    });
}

/** Garis SVG (mis. keris) menggambar diri saat masuk layar. */
function initDraw() {
    gsap.utils.toArray('[data-draw]').forEach((svg) => {
        const paths = [...svg.querySelectorAll('path, ellipse, circle')].filter((p) => !p.hasAttribute('stroke-dasharray'));
        paths.forEach((p) => p.setAttribute('pathLength', '1'));
        gsap.fromTo(
            paths,
            { strokeDasharray: 1, strokeDashoffset: 1 },
            {
                strokeDashoffset: 0,
                ease: 'power2.inOut',
                duration: 2.6,
                stagger: 0.12,
                clearProps: 'strokeDasharray,strokeDashoffset',
                scrollTrigger: { trigger: svg, start: 'top 80%', once: true },
            },
        );
    });
}

/**
 * Hero beranda: kereta melaju ke kanan SEBANDING dengan scroll (scrub), bukan sekali jalan. Berhenti scroll, kereta berhenti;
 * gulir balik, kereta pulang. Teks hero ikut naik dan memudar pelan sehingga transisi ke section berikutnya terasa menyambung.
 */
function initHero() {
    const hero = document.querySelector('[data-carriage-hero]');
    if (!hero) return;

    const carriage = hero.querySelector('[data-carriage]');
    const copy = hero.querySelector('[data-hero-copy]');
    // scrub kecil: Lenis sudah menghaluskan, scrub besar di atasnya membuat kereta tertinggal dan terasa melayang.
    const trigger = { trigger: hero, start: 0, end: 'bottom top', scrub: 0.15 };

    if (carriage) {
        gsap.fromTo(carriage, { x: 0 }, { x: () => window.innerWidth * 1.12, ease: 'none', scrollTrigger: trigger });
    }
    if (copy) {
        gsap.to(copy, { yPercent: -28, opacity: 0, ease: 'none', scrollTrigger: { ...trigger, end: 'bottom 35%' } });
    }
    const batik = hero.querySelector('.ks-kawung');
    if (batik) gsap.to(batik, { yPercent: 14, ease: 'none', scrollTrigger: trigger });
}

/**
 * Fullpage KHUSUS hero beranda. Satu gulir roda / swipe / tombol keyboard dari hero langsung meluncur penuh ke awal section
 * berikutnya (Koleksi), dan satu gulir naik dari awal Koleksi kembali ke hero. Di luar zona hero tidak ada yang diubah:
 * scroll tetap bebas dan halus. Kereta ikut meluncur karena geraknya terikat posisi scroll (scrub di initHero).
 */
function initHeroSnap() {
    const hero = document.querySelector('[data-carriage-hero]');
    if (!hero || !lenis) return;

    const drawer = document.getElementById('nav-drawer');
    const SLIDE = { duration: 1.15, easing: (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2), lock: true, force: true };
    let snapping = false;
    let guard = 0;
    let settleTimer = 0;
    let lastDir = 1; // arah gerak terakhir yang bermakna (lenis.direction kembali 0 saat berhenti)

    // Header menempel di atas layar, jadi section berikutnya berhenti tepat di bawah header (bukan tertutup olehnya).
    const headerH = () => document.querySelector('[data-site-header]')?.offsetHeight ?? 0;
    const heroEnd = () => Math.round(hero.getBoundingClientRect().bottom + window.scrollY - headerH());
    // Pada layar yang hero-nya lebih tinggi dari layar (ponsel landscape), fullpage dimatikan agar isi hero tetap bisa dibaca.
    const enabled = () => !drawer?.checked && !document.documentElement.classList.contains('ks-preload') && hero.offsetHeight <= window.innerHeight + 24;
    const syncClass = () => hero.classList.toggle('ks-hero-snap', enabled());

    const snapTo = (target) => {
        if (snapping) return;
        snapping = true;
        clearTimeout(guard);
        guard = setTimeout(() => (snapping = false), 2200); // jaring pengaman bila onComplete tidak terpanggil
        lenis.scrollTo(target, {
            ...SLIDE,
            onComplete: () => {
                clearTimeout(guard);
                snapping = false;
            },
        });
    };

    /** Memutuskan apakah gerakan ke arah `dir` (1 = turun, -1 = naik) harus diubah menjadi luncuran. Mengembalikan true bila ditangani. */
    const handle = (dir) => {
        if (!enabled()) return false;
        if (snapping) return true; // tahan input lain selama meluncur
        const y = window.scrollY;
        const end = heroEnd();
        if (dir > 0 && y < end - 2) {
            snapTo(end);
            return true;
        }
        if (dir < 0 && y > 0 && y <= end + 2) {
            snapTo(0);
            return true;
        }
        return false;
    };

    const inIgnored = (el) => !!el?.closest?.('[popover], dialog[open], [data-lenis-prevent], input, textarea, select');

    window.addEventListener(
        'wheel',
        (e) => {
            if (e.ctrlKey || Math.abs(e.deltaY) <= Math.abs(e.deltaX) || inIgnored(e.target)) return;
            lastDir = Math.sign(e.deltaY) || lastDir;
            if (handle(Math.sign(e.deltaY))) {
                e.preventDefault();
                e.stopPropagation(); // Lenis tidak ikut memproses gulir yang sudah diubah jadi luncuran
            }
        },
        { passive: false, capture: true },
    );

    // Sentuhan: keputusan diambil di gerakan jari pertama (masih bisa dibatalkan), lalu luncuran Lenis mengambil alih.
    let touchY = null;
    window.addEventListener('touchstart', (e) => (touchY = e.touches.length === 1 ? e.touches[0].clientY : null), { passive: true });
    window.addEventListener(
        'touchmove',
        (e) => {
            if (touchY === null || inIgnored(e.target)) return;
            const dy = touchY - e.touches[0].clientY; // > 0: jari bergerak naik, halaman ingin turun
            if (snapping || Math.abs(dy) >= 6) {
                const handled = snapping || handle(Math.sign(dy));
                if (handled && e.cancelable) e.preventDefault();
                if (handled) touchY = null;
            }
        },
        { passive: false },
    );

    window.addEventListener('keydown', (e) => {
        if (e.defaultPrevented || e.altKey || e.ctrlKey || e.metaKey) return;
        const active = document.activeElement;
        if (active && active !== document.body && active !== document.documentElement) return; // jangan ganggu tombol, tautan, form
        const down = e.key === 'ArrowDown' || e.key === 'PageDown' || (e.key === ' ' && !e.shiftKey);
        const up = e.key === 'ArrowUp' || e.key === 'PageUp' || (e.key === ' ' && e.shiftKey);
        if ((down || up) && handle(down ? 1 : -1)) e.preventDefault();
    });

    // Jangan pernah berhenti di tengah zona hero (mis. sisa momentum saat gulir naik dari Koleksi): rapikan ke sisi terdekat.
    lenis.on('scroll', (l) => {
        if (l.direction) lastDir = l.direction;
        clearTimeout(settleTimer);
        settleTimer = setTimeout(() => {
            if (snapping || !enabled()) return;
            const y = window.scrollY;
            const end = heroEnd();
            if (y > 2 && y < end - 2) snapTo(lastDir >= 0 ? end : 0);
        }, 160);
    });

    window.addEventListener('resize', syncClass);
    syncClass();
}

/** Akordeon FAQ: buka-tutup dengan tinggi yang dianimasikan. Tanpa JS, <details> bawaan browser tetap bekerja. */
export function initAccordions({ animate }) {
    const items = [...document.querySelectorAll('details[data-faq]')];
    if (!items.length) return;

    const panelOf = (details) => details.querySelector('[data-faq-panel]');

    const close = (details) => {
        const panel = panelOf(details);
        if (!details.open || details.dataset.closing) return;
        if (!animate || !panel) {
            details.open = false;
            return;
        }
        details.dataset.closing = '1';
        gsap.to(panel, {
            height: 0,
            opacity: 0,
            duration: 0.45,
            ease: 'power3.inOut',
            onComplete: () => {
                details.open = false;
                delete details.dataset.closing;
                gsap.set(panel, { clearProps: 'height,opacity' });
                ScrollTrigger.refresh();
            },
        });
    };

    const open = (details) => {
        const panel = panelOf(details);
        details.open = true;
        if (!animate || !panel) return;
        gsap.fromTo(
            panel,
            { height: 0, opacity: 0 },
            {
                height: 'auto',
                opacity: 1,
                duration: 0.6,
                ease: EASE,
                onComplete: () => {
                    gsap.set(panel, { clearProps: 'height,opacity' });
                    ScrollTrigger.refresh();
                },
            },
        );
    };

    items.forEach((details) => {
        details.querySelector('summary')?.addEventListener('click', (event) => {
            event.preventDefault();
            if (details.open && !details.dataset.closing) {
                close(details);
            } else if (!details.open) {
                items.forEach((other) => other !== details && close(other));
                open(details);
            }
        });
    });
}

/** Tombol "Salin" nomor rekening. */
export function initCopyButtons() {
    document.querySelectorAll('[data-copy]').forEach((button) => {
        const label = button.querySelector('[data-copy-label]');
        const idle = label?.textContent ?? '';
        let timer;

        button.addEventListener('click', async () => {
            const value = button.dataset.copy ?? '';
            try {
                await navigator.clipboard.writeText(value);
            } catch {
                // Cadangan untuk browser tanpa Clipboard API: seleksi teks lewat elemen sementara
                const area = document.createElement('textarea');
                area.value = value;
                area.setAttribute('readonly', '');
                area.style.position = 'fixed';
                area.style.opacity = '0';
                document.body.appendChild(area);
                area.select();
                try {
                    document.execCommand('copy');
                } finally {
                    area.remove();
                }
            }
            button.dataset.copied = 'true';
            if (label) label.textContent = button.dataset.copiedLabel ?? idle;
            clearTimeout(timer);
            timer = setTimeout(() => {
                delete button.dataset.copied;
                if (label) label.textContent = idle;
            }, 1800);
        });
    });
}

/**
 * Cara Belanja sebagai onboarding bertahap: satu langkah per layar, dengan indikator kemajuan, tombol Lanjut/Kembali,
 * panah keyboard, dan swipe di ponsel. Layar terakhir ("Selesai") memuat penutup dan ajakan bertindak.
 * Transisi: kereta kuda dari hero melintas panggung (Lanjut ke kanan, Kembali ke kiri) sementara isi langkah berganti; batik jadi latar tetap.
 * Berjalan juga saat prefers-reduced-motion (itu fungsi, bukan hiasan); bedanya hanya pergantian langkah tanpa transisi.
 * Tanpa JavaScript, semua langkah tampil berurutan sebagai daftar biasa.
 */
export function initOnboarding({ animate }) {
    const root = document.querySelector('[data-onboard]');
    if (!root) return;

    const slides = [...root.querySelectorAll('[data-onb-slide]')];
    const dots = [...root.querySelectorAll('[data-onb-dot]')];
    const prev = root.querySelector('[data-onb-prev]');
    const next = root.querySelector('[data-onb-next]');
    const current = root.querySelector('[data-onb-current]');
    const stepLabel = root.querySelector('[data-onb-step-label]');
    const doneLabel = root.querySelector('[data-onb-done-label]');
    const nextText = root.querySelector('[data-onb-next-text]');
    const stageEl = root.querySelector('[data-onb-stage]');
    const carriage = root.querySelector('[data-onb-carriage]');
    const bob = carriage?.querySelector('[data-onb-bob]');
    if (slides.length < 2 || !prev || !next) return;

    const last = slides.length - 1; // slide terakhir = layar "Selesai"
    let index = 0;
    let running = null; // timeline transisi yang sedang berjalan

    slides.forEach((slide, i) => {
        slide.classList.toggle('is-active', i === 0);
        slide.inert = i !== 0;
        slide.setAttribute('aria-hidden', i === 0 ? 'false' : 'true');
        slide.tabIndex = -1;
    });
    root.classList.add('is-ready');

    const paint = () => {
        dots.forEach((dot, i) => {
            const on = i <= index;
            dot.dataset.on = on ? 'true' : 'false';
            dot.setAttribute('aria-current', i === index ? 'step' : 'false');
        });
        if (current) current.textContent = String(index + 1);
        const done = index === last;
        if (stepLabel) stepLabel.hidden = done;
        if (doneLabel) doneLabel.hidden = !done;
        prev.disabled = index === 0;
        next.hidden = done;
        if (nextText) nextText.textContent = index === last - 1 ? next.dataset.labelLast : next.dataset.labelNext;
    };

    const go = (to) => {
        if (to === index || to < 0 || to > last) return;
        // Perintah baru datang saat transisi lama masih jalan: selesaikan yang lama seketika, lalu jalankan yang baru.
        // (Input tidak pernah diabaikan, jadi klik beruntun tetap terasa responsif.)
        if (running) running.progress(1);

        const dir = to > index ? 1 : -1;
        const out = slides[index];
        const inn = slides[to];
        const hadFocus = root.contains(document.activeElement);
        index = to;
        paint();

        inn.classList.add('is-active');
        inn.inert = false;
        inn.setAttribute('aria-hidden', 'false');
        out.inert = true;
        out.setAttribute('aria-hidden', 'true');
        if (hadFocus && (next.hidden || prev.disabled)) inn.focus({ preventScroll: true }); // tombol yang sedang fokus baru disembunyikan

        const finish = () => {
            out.classList.remove('is-active');
            gsap.set([out, inn, ...inn.querySelectorAll('[data-onb-pop]')], { clearProps: 'transform,opacity' });
            if (carriage) gsap.set([carriage, bob], { clearProps: 'all' });
            running = null;
        };
        if (!animate) return finish();

        const tl = gsap.timeline({ onComplete: finish });
        running = tl;

        if (!carriage || !stageEl) {
            tl.to(out, { opacity: 0, x: -48 * dir, duration: 0.28, ease: 'power2.in' }, 0).fromTo(
                inn,
                { opacity: 0, x: 64 * dir },
                { opacity: 1, x: 0, duration: 0.65, ease: EASE },
                0.16,
            );
            return;
        }

        // Kereta kuda hero melintas panggung. Lanjut: masuk dari kiri, menghadap dan melaju ke kanan.
        // Kembali: masuk dari kanan, menghadap dan melaju ke kiri. Isi langkah berganti saat kereta lewat di tengah.
        const W = stageEl.clientWidth;
        const CW = carriage.offsetWidth;
        const rightward = dir > 0;
        carriage.classList.toggle('is-rev', !rightward);
        const startX = rightward ? -CW : W;
        const endX = rightward ? W : -CW;
        const pops = inn.querySelectorAll('[data-onb-pop]');

        tl.set(carriage, { autoAlpha: 1, x: startX })
            .to(carriage, { x: endX, duration: 1.6, ease: 'power1.inOut' }, 0)
            .to(bob, { y: -5, duration: 0.16, repeat: 9, yoyo: true, ease: 'sine.inOut' }, 0) // hentakan roda dan kuda
            .to(out, { opacity: 0, x: -40 * dir, duration: 0.4, ease: 'power2.in' }, 0.4)
            .fromTo(inn, { opacity: 0 }, { opacity: 1, duration: 0.5, ease: 'power1.out' }, 0.9)
            .from(pops, { opacity: 0, y: 26, duration: 0.6, ease: EASE, stagger: 0.08 }, 0.95);
    };

    next.addEventListener('click', () => go(index + 1));
    prev.addEventListener('click', () => go(index - 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => go(i)));
    root.querySelectorAll('[data-onb-restart]').forEach((btn) => btn.addEventListener('click', () => go(0)));

    // Panah keyboard, selama panggung terlihat di layar dan fokus tidak berada di kolom isian
    document.addEventListener('keydown', (e) => {
        if (e.defaultPrevented || e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) return;
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        if (document.activeElement?.closest?.('input, textarea, select, [contenteditable]')) return;
        const rect = root.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > window.innerHeight) return;
        e.preventDefault();
        go(index + (e.key === 'ArrowRight' ? 1 : -1));
    });

    // Swipe mendatar (jari/pena): vertikal tetap menggulir halaman karena stage memakai touch-action: pan-y
    const stage = root.querySelector('[data-onb-stage]') ?? root;
    let start = null;
    stage.addEventListener('pointerdown', (e) => {
        start = e.pointerType === 'mouse' ? null : { x: e.clientX, y: e.clientY };
    });
    stage.addEventListener('pointerup', (e) => {
        if (!start) return;
        const dx = e.clientX - start.x;
        const dy = e.clientY - start.y;
        start = null;
        if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.5) go(index + (dx < 0 ? 1 : -1));
    });
    stage.addEventListener('pointercancel', () => (start = null));

    paint();
}

/** Dipanggil saat layar loading terbuka: scroll hidup lagi dan posisi pemicu dihitung ulang (lebar halaman bisa berubah saat kunci dilepas). */
export function resumeMotion() {
    lenis?.start();
    ScrollTrigger.refresh();
}

export function initMotion() {
    if (prefersReducedMotion()) return;

    document.documentElement.classList.add('ks-motion');
    initSmoothScroll();
    initProgressBar();
    initHero();
    initReveals();
    initParallax();
    initDraw();
    initHeroSnap();

    // Font dan foto mengubah tinggi halaman: hitung ulang posisi pemicu setelah semuanya siap.
    const refresh = () => ScrollTrigger.refresh();
    document.fonts?.ready.then(refresh);
    window.addEventListener('load', refresh, { once: true });
}
