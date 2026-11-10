<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasSlug;
use App\Support\ImageVariants;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasSlug, HasTranslations;

    protected $fillable = ['title_id', 'title_en', 'slug', 'body_id', 'body_en', 'cover', 'is_published', 'published_at'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected function slugSource(): string
    {
        return 'title_id';
    }

    protected function slugFallback(): string
    {
        return 'artikel';
    }

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            if ($article->is_published && blank($article->published_at)) {
                $article->published_at = now();
            }
        });

        static::saved(fn (Article $article) => ImageVariants::generate($article->cover));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn () => $this->tr('title'));
    }

    protected function body(): Attribute
    {
        return Attribute::get(fn () => $this->tr('body'));
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => media_url($this->cover));
    }

    /** URL versi kecil sampul artikel ('sm', 'md', 'og'). */
    public function coverVariant(string $variant = 'md'): ?string
    {
        return media_variant($this->cover, $variant);
    }

    protected function excerpt(): Attribute
    {
        return Attribute::get(fn () => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->body))), 160));
    }
}
