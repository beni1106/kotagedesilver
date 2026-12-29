<?php

namespace App\Support;

/**
 * Pengaturan rekening bank dan paket pengiriman disimpan sebagai teks "satu baris per butir, kolom dipisah |",
 * karena itulah yang dibaca tampilan publik. Kelas ini menerjemahkannya bolak-balik ke larik biasa supaya admin
 * mengisi form yang jelas (kolom Bank, Atas nama, dst.) dan tidak perlu mengetik tanda | sendiri.
 */
class SettingLines
{
    /** @return list<array{bank: string, holder: string, number: string, branch: string}> */
    public static function parseBanks(?string $text): array
    {
        return array_map(
            fn (array $c) => ['bank' => $c[0], 'holder' => $c[1] ?? '', 'number' => $c[2] ?? '', 'branch' => ($c[3] ?? '') === '-' ? '' : ($c[3] ?? '')],
            self::rows($text, 1),
        );
    }

    /** @param  array<int, array<string, mixed>>  $items */
    public static function composeBanks(array $items): string
    {
        return collect($items)
            ->filter(fn ($i) => filled($i['bank'] ?? null))
            ->map(fn ($i) => implode(' | ', [
                self::clean($i['bank']), self::clean($i['holder'] ?? ''), self::clean($i['number'] ?? ''), self::clean($i['branch'] ?? '') ?: '-',
            ]))
            ->implode("\n");
    }

    /** @return list<array<string, mixed>> */
    public static function parseServices(?string $id, ?string $en = null): array
    {
        $english = self::rows($en, 1);

        return array_map(function (array $c, int $i) use ($english) {
            $e = $english[$i] ?? [];

            return [
                'name' => $c[0], 'subtitle' => $c[1] ?? '', 'eta' => $c[2] ?? '', 'note' => $c[3] ?? '',
                'standard' => ($c[4] ?? '') === 'standar',
                'subtitle_en' => $e[1] ?? '', 'eta_en' => $e[2] ?? '', 'note_en' => $e[3] ?? '',
            ];
        }, self::rows($id, 1), array_keys(self::rows($id, 1)));
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array{0: string, 1: ?string} [teks Indonesia, teks Inggris atau null bila tak ada yang diisi]
     */
    public static function composeServices(array $items): array
    {
        $items = array_values(array_filter($items, fn ($i) => filled($i['name'] ?? null)));

        $id = array_map(fn ($i) => rtrim(implode(' | ', [
            self::clean($i['name']), self::clean($i['subtitle'] ?? ''), self::clean($i['eta'] ?? ''), self::clean($i['note'] ?? ''),
            ! empty($i['standard']) ? 'standar' : '',
        ])), $items);

        $hasEnglish = collect($items)->contains(fn ($i) => filled($i['subtitle_en'] ?? null) || filled($i['eta_en'] ?? null) || filled($i['note_en'] ?? null));
        $en = $hasEnglish
            ? array_map(fn ($i) => rtrim(implode(' | ', [
                self::clean($i['name']),
                self::clean(($i['subtitle_en'] ?? '') ?: ($i['subtitle'] ?? '')),
                self::clean(($i['eta_en'] ?? '') ?: ($i['eta'] ?? '')),
                self::clean(($i['note_en'] ?? '') ?: ($i['note'] ?? '')),
                ! empty($i['standard']) ? 'standar' : '',
            ])), $items)
            : null;

        return [implode("\n", $id), $en === null ? null : implode("\n", $en)];
    }

    /** @return list<list<string>> */
    private static function rows(?string $text, int $minColumns): array
    {
        return collect(preg_split('/\R/', (string) $text))
            ->map(fn ($line) => array_map('trim', explode('|', $line)))
            ->filter(fn ($cols) => count($cols) >= $minColumns && ($cols[0] ?? '') !== '')
            ->values()
            ->all();
    }

    /** Tanda | dan baris baru akan merusak format, jadi diganti. */
    private static function clean(?string $value): string
    {
        return trim(str_replace(['|', "\r", "\n"], ['/', ' ', ' '], (string) $value));
    }
}
