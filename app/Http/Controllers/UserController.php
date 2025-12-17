<?php

namespace App\Http\Controllers;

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

        // Précharger les relations nécessaires
        $user->load([
            'brouillons',
            'likedArticles.rythme', // précharge la relation rythme pour les articles likés
            'suivis',
            'suiveurs',
        ]);

        $articles_likes = $user->likedArticles; // articles aimés filtrés nature = 1

        return view('users.profile', compact('user', 'articles_likes'));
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
}
