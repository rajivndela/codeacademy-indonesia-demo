<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('public.articles.index', [
            'articles' => Article::where('status','published')->latest('published_at')->paginate(12),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->status === 'published',404);
        return view('public.articles.show', compact('article'));
    }
}
