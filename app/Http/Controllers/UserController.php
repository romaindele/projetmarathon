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
        $user = Auth::user() ?? User::first(); // fallback si pas connecté

        // Précharger relations nécessaires
        $user->load([
            'brouillons',
            'likes.rythme',
            'suivis',
            'suiveurs',
        ]);

        // Articles aimés (nature = 'like')
        $articles_likes = $user->likes->filter(fn($a) => $a->pivot->nature === 'like');

        // Rythme préféré
        $rythmePref = $articles_likes
            ->filter(fn($a) => $a->rythme)
            ->groupBy(fn($a) => $a->rythme->texte)
            ->map(fn($g) => $g->count())
            ->sortDesc()
            ->keys()
            ->first();

        // Compter abonnés / abonnements
        $suiveurs_count = $user->suiveurs()->count();
        $suivis_count = $user->suivis()->count();

        // Vérifier si l’utilisateur connecté suit ce profil (ici toujours vrai car c’est le profil connecté)
        $est_suivi = false; // inutile sur son propre profil

        return view('users.profile', compact(
            'user',
            'articles_likes',
            'rythmePref',
            'suiveurs_count',
            'suivis_count',
            'est_suivi'
        ));
    }



    /**
     * Afficher la page d'édition du profil
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('users.edit', compact('user'));
    }

    /**
     * Mettre à jour le profil
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && !str_contains($user->avatar, 'no-profile-picture.png')) {
                @unlink(public_path($user->avatar));
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = '/storage/' . $avatarPath;
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profil mis à jour avec succès !');
    }

    /**
     * Afficher le profil d’un autre utilisateur
     */
    public function show(User $user)
    {
        $authUser = Auth::user();

        $articlesLikes = $user->likes()
            ->wherePivot('nature', 1)
            ->with('rythme')
            ->get();

        $rythmePref = $articlesLikes
            ->filter(fn($a) => $a->rythme)
            ->groupBy(fn($a) => $a->rythme->texte)
            ->map(fn($group) => $group->count())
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


}
