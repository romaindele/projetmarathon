<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(Article $article)
    {
        $article->increment('nb_vues');

        // Charger les relations utiles
        $article->load(['editeur', 'avis.user', 'likes', 'rythme', 'accessibilite', 'conclusion']);

        return view('articles.show', compact('article'));
    }

    public function index()
    {
        $articles = Article::with(['editeur', 'rythme', 'accessibilite'])
            ->where('en_ligne', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('articles.index', compact('articles'));
    }
}
