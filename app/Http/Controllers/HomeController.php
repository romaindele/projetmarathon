<?php
namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // récupère l'utilisateur connecté

        return view('home', [
            'user' => $user,
            'articles_likes' => $user->likes,
            'suiveurs_count' => $user->suiveurs()->count(),
            'suivis_count' => $user->suivis()->count(),
            'est_suivi' => false, // impossible que l'utilisateur se suive lui-même
        ]);
    }
    public function welcome()
    {
        $articlesFixes = Article::whereIn('titre', [
            'Un style futuriste qui se fait vieux',
            'Laissez la New Wave vous submerger'
        ])->get();

        $articleAleatoire = Article::whereNotIn('titre', [
            'Un style futuriste qui se fait vieux',
            'Laissez la New Wave vous submerger'
        ])->inRandomOrder()->first();

        $articles = $articlesFixes;
        if ($articleAleatoire) {
            $articles->push($articleAleatoire);
        }
        return view('welcome', compact('articles'));
    }
}
