{{--
    Panggung kereta di hero. Foto asli menghadap kiri, dibalik dengan -scale-x-100 agar kereta dan kelima kuda menghadap kanan.
    Posisi [data-carriage] dikendalikan scroll (scrub GSAP, resources/js/motion.js): makin jauh hero di-scroll, makin jauh
    kereta melaju ke kanan; gulir balik, kereta pulang. Tanpa JavaScript atau dengan prefers-reduced-motion, kereta diam.
--}}
<div data-carriage-stage class="relative flex min-h-[17rem] flex-1 items-center overflow-hidden sm:min-h-[22rem] lg:min-h-[26rem]">
    <div class="relative mx-auto w-full max-w-[1440px]">
        <div data-carriage class="ks-carriage">
            <div class="ks-carriage-intro relative ml-[2%] w-[96%] lg:ml-[5.5%] lg:w-[69%]">
                <div class="absolute -bottom-3 left-[2%] h-8 w-[96%] bg-[radial-gradient(ellipse_at_center,rgb(0_0_0/0.6)_0,transparent_70%)]" aria-hidden="true"></div>
                <img src="{{ asset('images/kereta-kencana-5-kuda.webp') }}" width="1883" height="764" fetchpriority="high" decoding="async"
                     alt="{{ __('Miniatur Kereta Kencana lima kuda dari perak filigri') }}"
                     class="relative block h-auto w-full -scale-x-100 drop-shadow-[0_14px_18px_rgb(0_0_0/0.4)]">
            </div>
        </div>
    </div>
</div>
