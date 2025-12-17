<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    private function getFilteredArticles()
    {
        $query = Article::with(['editeur', 'rythme', 'accessibilite', 'conclusion']);

        if (Auth::check()) {
            // Si connecté : En ligne OU m'appartient
            $query->where(function($q) {
                $q->where('en_ligne', true)
                    ->orWhere('user_id', Auth::id());
            });
        } else {
            // Si visiteur : Uniquement en ligne
            $query->where('en_ligne', true);
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function index()
    {
        $articles = $this->getFilteredArticles()->get();
        return view('articles.index', compact('articles'));
    }

    public function byRythme($rythmeId)
    {
        $articles = $this->getFilteredArticles()
            ->where('rythme_id', $rythmeId)
            ->get();
        return view('articles.index', compact('articles'));
    }

    public function byAccessibilite($accessibiliteId)
    {
        $articles = $this->getFilteredArticles()
            ->where('accessibilite_id', $accessibiliteId)
            ->get();
        return view('articles.index', compact('articles'));
    }

    public function byConclusion($conclusionId)
    {
        $articles = $this->getFilteredArticles()
            ->where('conclusion_id', $conclusionId)
            ->get();
        return view('articles.index', compact('articles'));
    }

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
            ->limit(3)
            ->get();

        return view('articles.show', compact('article', 'articlesSimilaires'));
    }
}