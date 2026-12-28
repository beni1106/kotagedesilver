<x-filament-widgets::widget>
    <x-filament::section heading="Perlu dirapikan" :icon="count($items) ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-check-circle'" :icon-color="count($items) ? 'warning' : 'success'" compact>
        @forelse ($items as $item)
            <p style="margin:.35rem 0"><a href="{{ $item['url'] }}" style="color:var(--primary-600);font-weight:600;text-decoration:underline">{{ $item['text'] }}</a></p>
        @empty
            <p>Semua beres. Tidak ada yang perlu dirapikan saat ini.</p>
        @endforelse
    </x-filament::section>
</x-filament-widgets::widget>
