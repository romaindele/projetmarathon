<?php

use App\Http\Controllers\Controller;
use App\Models\User;

class SuiviController extends Controller
{
    public function store(User $user)
    {
        auth()->user()->suivis()->syncWithoutDetaching([$user->id]);

        return response()->json([
            'message' => 'Utilisateur suivi'
        ]);
    }
}
