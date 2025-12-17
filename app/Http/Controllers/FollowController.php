<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function store(User $user)
    {
        auth()->user()->suivis()->syncWithoutDetaching([$user->id]);
        return back(); // redirige vers la même page
    }
}
