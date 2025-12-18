<x-layout.app>
    <img src="{{ asset($user->avatar) }}"
         alt="Avatar" style="width:100px; border-radius:50%;">

    <h1>Profil de {{ $user->name }}</h1>

    <p>Followers : {{ $suiveurs_count }}</p>
    <p>Abonnements : {{ $suivis_count }}</p>

    @if(Auth::check() && Auth::id() !== $user->id)
        <x-follow-button :user="$user" />
    @endif

    <hr>

    <h2>Articles aimés</h2>
    @if($articles_likes->isEmpty())
        <p>Aucun article aimé</p>
    @else
        <ul>
            @foreach($articles_likes as $article)
                <li>
                    <a href="{{ route('articles.show', $article->id) }}">
                        {{ $article->titre }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <hr>

    <h2>Rythme préféré</h2>
    <p>{{ $rythmePref ?? 'Aucun rythme préféré' }}</p>
</x-layout.app>
