<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Conclusion;
use App\Models\Rythme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Profil de l’utilisateur connecté
     */
    public function profile()
    {
        $user = Auth::user();

        $user->load([
            'brouillons',
            'likes.rythme',
            'suivis',
            'suiveurs',
        ]);

        // Articles aimés
        $articles_likes = $user->likes
            ->filter(fn ($a) => $a->pivot->nature === 'like');

        // Rythme préféré
        $rythmePref = $articles_likes
            ->filter(fn ($a) => $a->rythme)
            ->groupBy(fn ($a) => $a->rythme->texte)
            ->map(fn ($g) => $g->count())
            ->sortDesc()
            ->keys()
            ->first();

        // Comptes
        $suiveurs_count = $user->suiveurs()->count();
        $suivis_count = $user->suivis()->count();

        // Profils recommandés (même rythme préféré)
        $utilisateursRecommandes = collect();

        if ($rythmePref) {
            $utilisateursRecommandes = User::where('id', '!=', $user->id)
                ->whereHas('likes', function ($q) use ($rythmePref) {
                    $q->wherePivot('nature', 'like')
                        ->whereHas('rythme', function ($r) use ($rythmePref) {
                            $r->where('texte', $rythmePref);
                        });
                })
                ->take(5)
                ->get();
        }

        return view('users.profile', compact(
            'user',
            'articles_likes',
            'rythmePref',
            'suiveurs_count',
            'suivis_count',
            'utilisateursRecommandes'
        ));
    }

    /**
     * Page édition profil
     */
    public function editProfile()
    {
        return view('users.edit', ['user' => Auth::user()]);
    }

    /**
     * Mise à jour profil
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = '/storage/' . $path;
        }

        $user->save();

        return redirect()->route('profile');
    }

    /**
     * Profil public d’un utilisateur
     */
    public function show(User $user)
    {
        $authUser = Auth::user();

        $articlesLikes = $user->likes()
            ->wherePivot('nature', 'likes')
            ->with('rythme')
            ->get();

        $rythmePref = $articlesLikes
            ->filter(fn ($a) => $a->rythme)
            ->groupBy(fn ($a) => $a->rythme->texte)
            ->map(fn ($g) => $g->count())
            ->sortDesc()
            ->keys()
            ->first();

        return view('users.show', [
            'user' => $user,
            'articles_likes' => $articlesLikes,
            'rythmePref' => $rythmePref,
            'suiveurs_count' => $user->suiveurs()->count(),
            'suivis_count' => $user->suivis()->count(),
            'est_suivi' => $authUser
                ? $authUser->suivis()->where('suivi_id', $user->id)->exists()
                : false,
        ]);
    }
    public function index(Request $request)
    {
        $users = User::whereHas('mesArticles', function ($query) use ($request) {
            $query->where('en_ligne', true);

            // Filtre conclusion
            if ($request->filled('conclusion_id')) {
                $query->where('conclusion_id', $request->conclusion_id);
            }

            // Filtre accessibilité
            if ($request->filled('accessibilite_id')) {
                $query->where('accessibilite_id', $request->accessibilite_id);
            }

            // Filtre rythme
            if ($request->filled('rythme_id')) {
                $query->where('rythme_id', $request->rythme_id);
            }
        })
            // Filtre par nom
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search);
            })
            ->withCount(['mesArticles as mes_articles_count' => function ($query) use ($request) {
                $query->where('en_ligne', true);

                if ($request->filled('conclusion_id')) {
                    $query->where('conclusion_id', $request->conclusion_id);
                }
                if ($request->filled('accessibilite_id')) {
                    $query->where('accessibilite_id', $request->accessibilite_id);
                }
                if ($request->filled('rythme_id')) {
                    $query->where('rythme_id', $request->rythme_id);
                }
            }])
            ->get();

        // Pour les selects
        $conclusions = Conclusion::all();
        $accessibilites = Accessibilite::all();
        $rythmes = Rythme::all();

        return view('users.index', compact(
            'users',
            'conclusions',
            'accessibilites',
            'rythmes'
        ));

    }

    public function toggleFollow(User $user)
    {
        $authUser = auth()->user();

        if ($authUser->suivis()->where('suivi_id', $user->id)->exists()) {
            $authUser->suivis()->detach($user->id);
        } else {
            $authUser->suivis()->attach($user->id);
        }

        return response()->json(['ok' => true]);
    }


}
