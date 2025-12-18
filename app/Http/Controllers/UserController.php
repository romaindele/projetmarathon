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
            ->wherePivot('nature', 'like')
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
}
