@php

    use App\Models\Article;
    $articles = Article::inRandomOrder()->limit(3)->get();

@endphp
@extends("layout.app")

@section('contenu')

    <h1>Nos recommendations</h1>
    @if($articles->isEmpty())
        <p>aucun article disponible</p>
    @else
        <ul>
            @foreach($articles as $article)
                <x-article-card :article="$article" />

            @endforeach
        </ul>
    @endif


@endsection
