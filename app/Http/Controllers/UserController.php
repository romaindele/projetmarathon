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
        $user = Auth::user() ?? User::first();
        $user->load(['mesArticles', 'brouillons', 'likedArticles', 'suivis', 'suiveurs', 'avis']);
        return view('users.profile', compact('user'));
        $user = Auth::user() ?? User::first(); // fallback pour tester sans auth

        $user->load([
            'mesArticles',
            'brouillons',
            'likedArticles',
            'suivis',
            'suiveurs',
            'avis',
        ]);

        $articles_likes = $user->likedArticles;

        return view('users.profile', compact('user', 'articles_likes'));
    }

    public function editProfile()
    {
        $user = Auth::user() ?? User::first();
        return view('users.edit', compact('user'));
    }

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

    public function show(User $user)
    {
        $authUser = Auth::user();

        // Récupère les articles que l'utilisateur a likés
        $articlesLikes = $user->likes()
            ->wherePivot('nature', 1) // <-- change 'like' en 1
            ->with('rythme')
            ->get();


        // Trouve le rythme le plus aimé
        $rythmePref = $articlesLikes
            ->filter(fn($a) => $a->rythme) // ignore les articles sans rythme
            ->groupBy(fn($a) => $a->rythme->texte) // groupe par texte du rythme
            ->map(fn($group) => $group->count()) // compte combien d'articles pour chaque rythme
            ->sortDesc()
            ->keys()
            ->first(); // prend le rythme le plus aimé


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
