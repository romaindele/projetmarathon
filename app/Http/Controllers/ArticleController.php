<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function show(Article $article)
    {
        if (!$article->en_ligne && (!Auth::check() || Auth::id() !== $article->user_id)) {
            abort(403);
        }

        $article->increment('nb_vues');

        $article->load(['editeur', 'avis.user', 'likes', 'rythme', 'accessibilite', 'conclusion']);

        $articlesSimilaires = Article::where('id', '!=', $article->id)
            ->where('en_ligne', true)
            ->where('rythme_id', $article->rythme_id)
            ->with(['rythme', 'accessibilite', 'conclusion', 'editeur'])
            ->limit(3)
            ->get();

        return view('articles.show', compact('article', 'articlesSimilaires'));
    }

    public function index()
    {
        $articles = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where('en_ligne', true)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('articles.index', compact('articles'));
    }

    public function byRythme($rythmeId) {
        $articles = Article::where('rythme_id', $rythmeId)->where('en_ligne', true)->get();
        return view('articles.index', compact('articles'));
    }

    public function byAccessibilite($accessibiliteId) {
        $articles = Article::where('accessibilite_id', $accessibiliteId)->where('en_ligne', true)->get();
        return view('articles.index', compact('articles'));
    }

    public function byConclusion($conclusionId) {
        $articles = Article::where('conclusion_id', $conclusionId)->where('en_ligne', true)->get();
        return view('articles.index', compact('articles'));
    }
}