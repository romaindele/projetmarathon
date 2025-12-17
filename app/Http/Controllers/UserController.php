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

    /**
     * Afficher le formulaire pour éditer son profil
     */
    public function editProfile()
    {
        $user = Auth::user() ?? User::first();
        return view('users.edit', compact('user'));
    }

    /**
     * Mettre à jour le profil de l’utilisateur
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validation des champs
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Mise à jour du nom et de l'email
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Mise à jour du mot de passe si fourni
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        // Mise à jour de l'avatar si un fichier est uploadé
        if ($request->hasFile('avatar')) {
            // Supprime l'ancien avatar si ce n'est pas l'image par défaut
            if ($user->avatar && !str_contains($user->avatar, 'no-profile-picture.png')) {
                @unlink(public_path($user->avatar));
            }

            // Stockage du nouvel avatar
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = '/storage/' . $avatarPath;
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profil mis à jour avec succès !');
    }

    public function show(User $user)
    {
        $authUser = Auth::user(); // visiteur connecté

        return view('users.show', [
            'user' => $user,                              // profil visité
            'articles_likes' => $user->likes,            // articles aimés
            'ambiances' => $user->ambiances ?? collect(), // rythmes/ambiances
            'suiveurs_count' => $user->suiveurs()->count(),
            'suivis_count' => $user->suivis()->count(),
            'est_suivi' => $authUser
                ? $authUser->suivis()->where('suivi_id', $user->id)->exists()
                : false,                                  // suivi ou non
        ]);
    }
}


