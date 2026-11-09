<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasTranslations;

    protected $fillable = ['question_id', 'question_en', 'answer_id', 'answer_en', 'sort_order'];

    protected function question(): Attribute
    {
        return Attribute::get(fn () => $this->tr('question'));
    }

    protected function answer(): Attribute
    {
        return Attribute::get(fn () => $this->tr('answer'));
    }
}
