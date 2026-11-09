<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasTranslations;

    protected $fillable = ['slug', 'title_id', 'title_en', 'body_id', 'body_en'];

    protected function title(): Attribute
    {
        return Attribute::get(fn () => $this->tr('title'));
    }

    protected function body(): Attribute
    {
        return Attribute::get(fn () => $this->tr('body'));
    }
}
