{{-- Ajakan WhatsApp: panel Sogan dengan pita Parang di tepi atas. --}}
<section class="mx-4 mb-16 sm:mx-6 lg:mx-20 lg:mb-28">
    <div data-reveal="scale" class="mx-auto max-w-[1280px] border border-primary/40 bg-[linear-gradient(135deg,#2a1a10,#1f1711_70%)]">
        <x-parang-band height="h-[18px]" class="border-t-0" />
        <div class="flex flex-wrap items-center justify-between gap-x-14 gap-y-8 px-6 py-12 sm:px-10 lg:px-[72px] lg:py-16">
            <div class="min-w-64 max-w-[38rem] flex-1">
                <x-section-title class="mb-4 text-balance">{{ __('Belum menemukan yang Anda cari?') }}</x-section-title>
                <p class="text-lg leading-relaxed text-base-content/85">{{ __('Kami menerima pesanan custom. Kirim gambar atau ide desain Anda, tim kami akan membalas.') }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ wa_link(__('Halo, saya ingin pesan produk custom')) }}" target="_blank" rel="noopener" class="ks-btn ks-btn-gold"><x-ks-icon name="whatsapp" class="size-[18px]" /> {{ __('Chat WhatsApp') }}</a>
                @if (setting('phone'))
                    <a href="tel:{{ preg_replace('/\s+/', '', setting('phone')) }}" class="ks-btn ks-btn-ghost">{{ __('Telepon') }} {{ setting('phone') }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
