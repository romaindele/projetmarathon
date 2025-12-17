<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function show(Article $article)
    {

        if (!$article->en_ligne && (!Auth::check() || Auth::id() !== $article->editeur->id)) {
            abort(403);
        }

        $article->increment('nb_vues');


        $article->load(['editeur', 'avis.user', 'likes', 'rythme', 'accessibilite', 'conclusion']);


        $articlesSimilaires = Article::where('id', '!=', $article->id)
            ->where('en_ligne', true)
            ->where('rythme_id', $article->rythme_id)
            ->limit(3)
            ->get();

        return view('articles.show', compact('article', 'articlesSimilaires'));
    }

    public function index()
    {
        $articles = Article::with(['editeur', 'rythme', 'accessibilite'])
            ->where('en_ligne', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create', [
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all(),
        ]);
    }

}
