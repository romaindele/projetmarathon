<x-layout.app>
    <img src="{{ $user->avatar ? $user->avatar : Vite::asset('resources/images/no-profile-picture.png') }}"
         alt="Avatar" style="width:100px; border-radius:50%;">

    <h1>Profil de {{ $user->name }}</h1>

    <p>Followers : {{ $suiveurs_count }}</p>
    <p>Abonnements : {{ $suivis_count }}</p>

    @auth
        @if(Auth::id() !== $user->id)
            @if(!$est_suivi)
                <form method="POST" action="{{ route('users.follow', $user->id) }}">
                    @csrf
                    <button type="submit">Suivre</button>
                </form>
            @else
                <p>Vous suivez déjà cet utilisateur</p>
            @endif
        @endif
    @endauth

    <hr>

    <h2>Articles aimés</h2>
    @if($articles_likes->isEmpty())
        <p>Aucun article aimé</p>
    @else
        <ul>
            @foreach($articles_likes as $article)
                <li>
                    <a href="{{ route('articles.show', $article->id) }}">
                        {{ $article->titre ?? $article->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <hr>

    <h2>Rythmes & ambiances préférés</h2>
    @if($ambiances->isEmpty())
        <p>Aucune ambiance préférée</p>
    @else
        <ul>
            @foreach($ambiances as $ambiance)
                <li>{{ $ambiance->name }}</li>
            @endforeach
        </ul>
    @endif

</x-layout.app>
