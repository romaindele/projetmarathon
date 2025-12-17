<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
public function store(User $user)
{
    $authUser = auth()->user();

    // Si l'utilisateur est déjà suivi, on se désabonne
    if ($authUser->suivis()->where('suivi_id', $user->id)->exists()) {
        $authUser->suivis()->detach($user->id);
    } else {
        // Sinon, on suit
        $authUser->suivis()->syncWithoutDetaching([$user->id]);
    }

    return back();
}
}
