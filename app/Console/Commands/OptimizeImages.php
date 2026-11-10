<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Support\ImageVariants;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize
        {--force : Buat ulang semua versi, termasuk yang sudah ada}
        {--prune : Hapus versi kecil yang foto aslinya sudah tidak dipakai}';

    protected $description = 'Buat versi kecil (480 px, 900 px, og) dari foto produk, kategori, dan sampul artikel';

    public function handle(): int
    {
        if (! function_exists('imagewebp')) {
            $this->error('Ekstensi PHP GD dengan dukungan WebP tidak tersedia. Aktifkan "gd" di PHP, lalu ulangi.');

            return self::FAILURE;
        }

        $paths = $this->referencedPaths();
        $made = 0;

        $this->info(count($paths).' foto ditemukan di database.');

        $bar = $this->output->createProgressBar(count($paths));
        $bar->start();

        foreach ($paths as $path) {
            $made += ImageVariants::generate($path, (bool) $this->option('force'));
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info($made.' file versi kecil dibuat.');

        $missing = collect($paths)->filter(fn ($p) => ImageVariants::isLocalPath($p) && ! Storage::disk('public')->exists($p))->count();
        if ($missing > 0) {
            $this->warn($missing.' foto tercatat di database tetapi file aslinya tidak ada di storage/app/public.');
        }

        if ($this->option('prune')) {
            $this->info($this->prune($paths).' file versi kecil yatim dihapus.');
        }

        return self::SUCCESS;
    }

    /** @return list<string> Semua path foto lokal yang dipakai database. */
    private function referencedPaths(): array
    {
        $paths = [];

        Product::query()->select(['id', 'images'])->each(function ($product) use (&$paths) {
            foreach ((array) $product->images as $path) {
                $paths[] = $path;
            }
        });

        $paths = array_merge(
            $paths,
            Category::query()->whereNotNull('image')->pluck('image')->all(),
            Article::query()->whereNotNull('cover')->pluck('cover')->all(),
        );

        return array_values(array_unique(array_filter($paths, fn ($p) => ImageVariants::isLocalPath(is_string($p) ? $p : null))));
    }

    /** Hapus file di folder _w480, _w900, _og yang namanya tidak cocok dengan foto asli mana pun. */
    private function prune(array $referenced): int
    {
        $disk = Storage::disk('public');
        $keep = array_flip(array_map(fn ($p) => pathinfo($p, PATHINFO_FILENAME), $referenced));
        $dirs = array_column(ImageVariants::VARIANTS, 'dir');
        $removed = 0;

        foreach ($disk->allFiles() as $file) {
            $parent = basename(dirname($file));

            if (in_array($parent, $dirs, true) && ! isset($keep[pathinfo($file, PATHINFO_FILENAME)])) {
                $disk->delete($file);
                $removed++;
            }
        }

        return $removed;
    }
}
