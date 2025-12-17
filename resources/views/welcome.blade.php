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
                <a href="{{ route('articles.show', ['article' => $article->id]) }}">
                        {{ $article->titre }}
                </a>
            @endforeach
        </ul>
    @endif


@endsection