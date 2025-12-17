<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Conclusion;
use App\Models\Rythme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function show(Article $article)
    {
        $article->load([
            'editeur',
            'rythme',
            'accessibilite',
            'conclusion',
            'avis.user' // important pour les commentaires
        ]);

        // Trier les avis du plus récent au plus ancien
        $avis = $article->avis()->latest()->get();

        $articlesSimilaires = Article::where('id', '!=', $article->id)
            ->where('en_ligne', true)
            ->where('rythme_id', $article->rythme_id)
            ->limit(3)
            ->get();

        return view('articles.show', compact('article', 'avis', 'articlesSimilaires'));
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|max:2048',
            'media' => 'required|mimes:mp3,wav,ogg|max:10240', // obligatoire
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        // Upload des fichiers
        $validated['image'] = $request->file('image')->store('images', 'public');
        $validated['media'] = $request->file('media')->store('audio', 'public');

        $validated['user_id'] = auth()->id();
        $validated['en_ligne'] = 1;
        $validated['nb_vues'] = 0;

        Article::create($validated);

        return redirect()->route('articles.index')->with('success', 'Article créé avec succès !');
    }
    public function like(Request $request, Article $article)
    {
        $user = auth()->user();

        if ($request->nature === 'remove') {
            $user->likes()->detach($article->id);
            return back();
        }

        $nature = $request->nature === 'like' ? 1 : 0;

        $user->likes()->syncWithoutDetaching([
            $article->id => ['nature' => $nature]
        ]);

        return back();
    }

    public function comment(Request $request, Article $article)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000',
        ]);

        $article->avis()->create([
            'user_id' => auth()->id(),
            'contenu' => $request->contenu,
        ]);

        return back()->with('success', 'Commentaire ajouté !');
    }


}
