<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()->recent()->paginate(6);
        return view('articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        if (!$article->is_published || $article->published_at > now()) {
            abort(404);
        }

        // Fetch related products linked to this article (max 3 per PRD)
        $products = $article->products()->active()->get();

        // Get 3 other recent published articles for the sidebar/footer
        $recentArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->recent()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'products', 'recentArticles'));
    }
}
