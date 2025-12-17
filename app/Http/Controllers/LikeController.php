<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class LikeController extends Controller
{
    public function toggle(Request $request, Article $article)
    {
        $user = auth()->user();
        $nature = $request->input('nature');

        $existing = $user->likes()->where('article_id', $article->id)->first();

        if ($existing) {
            if ($nature === 'remove' || $existing->pivot->nature === $nature) {
                // Supprimer le like ou dislike existant
                $user->likes()->detach($article->id);
            } else {
                // Changer la nature (like → dislike ou inverse)
                $user->likes()->updateExistingPivot($article->id, ['nature' => $nature]);
            }
        } else {
            // Ajouter nouveau like ou dislike
            $user->likes()->attach($article->id, ['nature' => $nature]);
        }

        return back();
    }
}
