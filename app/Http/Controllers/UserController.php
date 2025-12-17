<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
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


