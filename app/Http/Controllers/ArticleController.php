<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        return view('articles.index', [
            'articles' => Article::published()->latest('published_at')->paginate(9),
        ]);
    }

    public function show(Article $article)
    {
        abort_unless(Article::published()->whereKey($article->getKey())->exists(), 404);

        return view('articles.show', [
            'article' => $article,
            'others' => Article::published()->where('id', '!=', $article->id)->latest('published_at')->limit(3)->get(),
        ]);
    }
}
