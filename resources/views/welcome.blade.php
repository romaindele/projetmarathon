@php

    use App\Models\Article;
    $articles = Article::inRandomOrder()->limit(3)->get();

@endphp
@extends("layout.app")

@section('contenu')
    C'est le point de départ.

    <h1>Liste articles</h1>
    @if($articles->isEmpty())
        <p>aucun article disponible</p>
    @else
        <ul>
            @foreach($articles as $article)
                <li>
                    <a href="{{ route('article.show', $article->id) }}">
                        {{ $article->titre }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif


@endsection