<x-filament-widgets::widget>
    <style>
        .ks-start { display: grid; gap: 1.5rem; }
        .ks-start-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
        .ks-start-head h2 { font-size: 1.5rem; font-weight: 700; line-height: 1.2; margin: 0; }
        .ks-start-head p { margin: .25rem 0 0; color: var(--gray-500); }
        .ks-tiles { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(15rem, 1fr)); }
        .ks-tile { display: flex; flex-direction: column; gap: .5rem; padding: 1.25rem; border-radius: .75rem; text-decoration: none; color: inherit;
            background: #fff; border: 1px solid var(--gray-200); transition: border-color .15s, box-shadow .15s, transform .15s; }
        .dark .ks-tile { background: var(--gray-900); border-color: rgb(255 255 255 / .1); }
        .ks-tile:hover { border-color: var(--primary-500); box-shadow: 0 4px 18px rgb(0 0 0 / .08); transform: translateY(-2px); }
        .ks-tile svg { width: 2.5rem; height: 2.5rem; color: var(--primary-600); }
        .dark .ks-tile svg { color: var(--primary-400); }
        .ks-tile strong { font-size: 1.1rem; line-height: 1.3; }
        .ks-tile span { color: var(--gray-500); font-size: .9rem; }
        .ks-guide { display: grid; gap: .75rem; grid-template-columns: repeat(auto-fit, minmax(15rem, 1fr)); margin: 0; padding: 0; list-style: none; counter-reset: g; }
        .ks-guide li { counter-increment: g; display: flex; gap: .75rem; align-items: flex-start; font-size: .95rem; }
        .ks-guide li::before { content: counter(g); flex: none; display: grid; place-items: center; width: 1.75rem; height: 1.75rem; border-radius: 999px;
            background: var(--primary-600); color: #fff; font-weight: 700; font-size: .85rem; }
    </style>

    <div class="ks-start">
        <div class="ks-start-head">
            <div>
                <h2>Halo, {{ $name }}!</h2>
                <p>Mau mengerjakan apa hari ini? Pilih salah satu di bawah.</p>
            </div>
            <x-filament::button tag="a" :href="$siteUrl" target="_blank" icon="heroicon-o-arrow-top-right-on-square" size="lg">
                Lihat situs
            </x-filament::button>
        </div>

        <div class="ks-tiles">
            @foreach ($tiles as $tile)
                <a href="{{ $tile['url'] }}" class="ks-tile">
                    <x-filament::icon :icon="$tile['icon']" />
                    <strong>{{ $tile['title'] }}</strong>
                    <span>{{ $tile['hint'] }}</span>
                </a>
            @endforeach
        </div>

        <x-filament::section heading="Cara memakai, tiga langkah" icon="heroicon-o-light-bulb" compact>
            <ol class="ks-guide">
                <li><div>Pilih menu di kolom kiri, misalnya <strong>Produk</strong>.</div></li>
                <li><div>Ubah isinya, lalu tekan tombol <strong>Simpan</strong>. Kalau tidak jadi, tekan <strong>Batal</strong>.</div></li>
                <li><div>Tekan <strong>Lihat situs</strong> di kanan atas untuk memeriksa hasilnya.</div></li>
            </ol>
        </x-filament::section>
    </div>
</x-filament-widgets::widget>
