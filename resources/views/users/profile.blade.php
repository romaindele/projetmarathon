<x-layout.app>

    <!-- Avatar + nom -->
    <img src="{{ $user->avatar ?: Vite::asset('resources/images/no-profile-picture.png') }}"
         alt="Avatar" style="width:100px; border-radius:50%;">
    <h1>Profil de {{ $user->name }}</h1>

    <p>Followers : {{ $suiveurs_count }}</p>
    <p>Abonnements : {{ $suivis_count }}</p>

    <a href="{{ route('profile.edit') }}">Modifier mon profil</a>

    <hr>

    <!-- Articles en brouillon -->
    <h2>Articles en cours de rédaction</h2>
    @forelse($user->brouillons as $article)
        <x-article-card :article="$article" />
    @empty
        <p>Aucun article en cours.</p>
    @endforelse

    <hr>

    <!-- Articles aimés -->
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

    <!-- Rythme préféré -->
    <h2>Rythme préféré</h2>
    @if($rythmePref)
        <p>{{ $rythmePref }}</p>
    @else
        <p>Aucun rythme préféré</p>
    @endif

    <hr>

    <!-- Profils recommandés -->
    <h2>Profils recommandés</h2>
    @if($utilisateursRecommandes->isEmpty())
        <p>Aucune recommandation pour le moment.</p>
    @else
        <ul>
            @foreach($utilisateursRecommandes as $u)
                <li>
                    <a href="{{ route('users.show', $u->id) }}">
                        {{ $u->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <hr>

    <!-- Abonnements -->
    <h2>Abonnements</h2>
    <ul>
        @forelse($user->suivis as $suivi)
            <li>
                <a href="{{ route('users.show', $suivi->id) }}">
                    {{ $suivi->name }}
                </a>
            </li>
        @empty
            <li>Vous ne suivez personne.</li>
        @endforelse
    </ul>

    <!-- Abonnés -->
    <h2>Abonnés</h2>
    <ul>
        @forelse($user->suiveurs as $suiveur)
            <li>{{ $suiveur->name }}</li>
        @empty
            <li>Vous n'avez pas d'abonnés.</li>
        @endforelse
    </ul>

</x-layout.app>
