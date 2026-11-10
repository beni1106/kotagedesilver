/*
 * JavaScript ringan tanpa framework. Menu mobile memakai drawer daisyUI (tanpa JS).
 * Atribut data-* di bawah dipasang oleh view Blade.
 */

// Carousel produk pilihan: tombol panah menggulir hampir satu layar
document.querySelectorAll('[data-scroller]').forEach((section) => {
    const track = section.querySelector('[data-scroller-track]');
    if (!track) return;

    section.querySelectorAll('[data-scroll]').forEach((button) => {
        button.addEventListener('click', () => {
            const direction = Number(button.dataset.scroll) || 1;
            track.scrollBy({ left: direction * track.clientWidth * 0.85, behavior: 'smooth' });
        });
    });
});

// Galeri di halaman produk: klik thumbnail untuk mengganti foto utama
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const main = gallery.querySelector('[data-gallery-main]');
    const thumbs = [...gallery.querySelectorAll('[data-gallery-thumb]')];
    if (!main || !thumbs.length) return;

    thumbs.forEach((thumb) =>
        thumb.addEventListener('click', () => {
            main.src = thumb.dataset.src;
            thumbs.forEach((other) => other.setAttribute('aria-current', other === thumb ? 'true' : 'false'));
        }),
    );
});

// Pilihan ukuran di halaman produk: ganti harga, keterangan PO, dan tautan WhatsApp
const variantButtons = [...document.querySelectorAll('[data-variant]')];
if (variantButtons.length) {
    const priceOut = document.querySelector('[data-price-out]');
    const poNote = document.querySelector('[data-po-note]');
    const waLinks = [...document.querySelectorAll('[data-wa-link]')];

    const selectVariant = (button) => {
        variantButtons.forEach((other) => other.setAttribute('aria-pressed', other === button ? 'true' : 'false'));
        if (priceOut) priceOut.textContent = button.dataset.price;
        const preorder = button.dataset.po === '1';
        if (poNote) poNote.classList.toggle('hidden', !preorder);
        waLinks.forEach((link) => {
            link.href = button.dataset.wa;
            const label = link.querySelector('[data-wa-label]');
            if (label) label.textContent = preorder ? link.dataset.labelPo : link.dataset.labelReady;
        });
    };

    variantButtons.forEach((button) => button.addEventListener('click', () => selectVariant(button)));
}

// Esc menutup mega menu yang terbuka lewat fokus keyboard
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const open = document.querySelector('[data-mega]:focus-within');
    if (open && document.activeElement instanceof HTMLElement) document.activeElement.blur();
});

// Foto yang gagal dimuat dibuang agar tidak tampil ikon gambar rusak. Menggantikan atribut onerror inline,
// sehingga Content-Security-Policy bisa melarang skrip inline sepenuhnya.
document.addEventListener(
    'error',
    (event) => {
        const img = event.target;
        if (img instanceof HTMLImageElement && img.hasAttribute('data-hide-on-error')) img.remove();
    },
    true,
);
// Foto yang sudah gagal sebelum skrip ini berjalan
document.querySelectorAll('img[data-hide-on-error]').forEach((img) => {
    if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) img.remove();
});

// Dropdown "Urutkan" di katalog: kirim form saat pilihan berubah (pengganti onchange inline).
document.querySelectorAll('[data-auto-submit]').forEach((field) => {
    field.addEventListener('change', () => field.form?.submit());
});
