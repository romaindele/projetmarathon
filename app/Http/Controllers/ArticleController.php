<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Conclusion;
use App\Models\Rythme;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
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

    public function index(Request $request)
    {
        $this->authorize('viewAny', Article::class);

        $query = $this->getFilteredArticles();

        // Applique les filtres uniquement ici
        if ($request->filled('search')) {
            $query->where('titre', 'like', '%' . $request->search);
        }
        if ($request->filled('conclusion_id')) {
            $query->where('conclusion_id', $request->conclusion_id);
        }
        if ($request->filled('accessibilite_id')) {
            $query->where('accessibilite_id', $request->accessibilite_id);
        }
        if ($request->filled('rythme_id')) {
            $query->where('rythme_id', $request->rythme_id);
        }

        $articles = $query->get();

        // Pour les listes déroulantes
        $conclusions = Conclusion::all();
        $accessibilites = Accessibilite::all();
        $rythmes = Rythme::all();

        return view('articles.index', compact('articles', 'conclusions', 'accessibilites', 'rythmes'));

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
        $this->authorize('view', $article);
        if (!$article->en_ligne && (!Auth::check() || Auth::id() !== $article->user_id)) {
            abort(403);
        }
        $article->increment('nb_vues');
        $article->load(['editeur', 'avis.user', 'likes', 'rythme', 'accessibilite', 'conclusion']);
        $avis = $article->avis()->latest()->get();

        $articlesSimilaires = Article::where('id', '!=', $article->id)
            ->where('en_ligne', true)
            ->where('rythme_id', $article->rythme_id)
            ->limit(3)
            ->get();

        $userVote = auth()->check()
            ? $article->likes()->where('user_id', auth()->id())->first()
            : null;

        return view('articles.show', compact('article', 'avis', 'articlesSimilaires','userVote'));
    }



    public function create()
    {
        $this->authorize('create', Article::class);
        return view('articles.create', [
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);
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

        //Si l'article est déja en ligne on le laisse sinon 0
        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        $validated['nb_vues'] = 0;

        Article::create($validated);

        return redirect()->route('articles.index')->with('success', 'Article créé avec succès !');
    }
    /**
     * Formulaire de modification
     */
    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        return view('articles.edit', [
            'article' => $article,
            'rythmes' => Rythme::all(),
            'accessibilites' => Accessibilite::all(),
            'conclusions' => Conclusion::all(),
        ]);
    }

    /**
     * Mise à jour de l’article
     */
    public function update(Request $request, Article $article)
    {
        //if ($article->user_id !== Auth::id()) {
          //  abort(403);
        //}

        $this->authorize('update', $article);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'audio' => 'nullable|mimes:mp3,wav,ogg',

            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        if ($request->hasFile('audio')) {
            $validated['audio'] = $request->file('audio')->store('audios', 'public');
        }

        $validated['en_ligne'] = $request->has('en_ligne') ? 1 : 0;

        $article->update($validated);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Article modifié avec succès');
    }

    public function like(Request $request, Article $article)
    {
        $user = auth()->user();

        if (!$user) return back();

        $nature = $request->nature === 'like' ? 1 : 0;

        $existing = $user->likes()->where('article_id', $article->id)->first();

        if ($existing) {
            // Si l'utilisateur a déjà voté
            if ($existing->pivot->nature == $nature) {
                // Même nature → retirer le vote
                $user->likes()->detach($article->id);
            } else {
                // Nature différente → mettre à jour
                $user->likes()->updateExistingPivot($article->id, ['nature' => $nature]);
            }
        } else {
            // Pas encore voté → créer le pivot
            $user->likes()->attach($article->id, ['nature' => $nature]);
        }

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


    public function destroy(Article $article)
    {
        // Sécurité : seul le créateur peut supprimer
        //if ($article->user_id !== auth()->id()) {
            //abort(403);
        //}

        // Supprimer les fichiers associés si besoin
        if ($article->photo) {
            @unlink(storage_path('app/public/' . $article->photo));
        }
        if ($article->audio) {
            @unlink(storage_path('app/public/' . $article->audio));
        }

        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Article supprimé avec succès.');
    }


}
