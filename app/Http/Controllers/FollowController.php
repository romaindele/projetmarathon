<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function store(User $user)
    {
        $authUser = auth()->user();

        if ($authUser->suivis()->where('suivi_id', $user->id)->exists()) {
            $authUser->suivis()->detach($user->id);
            return response()->json(['following' => false]);
        }

        $authUser->suivis()->syncWithoutDetaching([$user->id]);
        return response()->json(['following' => true]);
    }

}
