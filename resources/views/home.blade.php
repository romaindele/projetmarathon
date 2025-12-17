@extends("layout.app")

@section('contenu')

    <h1>Profil de {{ $user->name }}</h1>

    <p>Followers : {{ $suiveurs_count }}</p>
    <p>Abonnements : {{ $suivis_count }}</p>

    <h2>Articles aimés</h2>

    <ul>
        @foreach($articles_likes as $article)
            <li>{{ $article->titre ?? $article->title }}</li>
        @endforeach
    </ul>

@endsection
