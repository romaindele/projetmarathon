<x-layout.app>
    <!-- Avatar et nom -->
    <img src="{{ $user->avatar ?: Vite::asset('resources/images/no-profile-picture.png') }}"
         alt="Avatar" style="width:100px; border-radius:50%;">
    <h1>Profil de {{ $user->name }}</h1>

    <!-- Bouton édition si c'est le profil de l'utilisateur connecté -->
    @if(Auth::id() === $user->id)
        <a href="{{ route('profile.edit') }}">Modifier mon profil</a>
    @endif

    <!-- Articles en cours de rédaction -->
    <h2>Articles en cours de rédaction</h2>
    @forelse($user->brouillons as $article)
        <x-article-card :article="$article" />
    @empty
        <p>Aucun article en cours.</p>
    @endforelse

    <h2>Articles aimés</h2>
    @if($articles_likes->isEmpty())
        <p>Aucun article aimé</p>
    @else
        <ul>
            @foreach($articles_likes as $article)
                <li>
                    <a href="{{ route('articles.show', $article->id) }}">{{ $article->titre }}</a>
                    @if($article->rythme)
                        - Rythme : {{ $article->rythme->texte }}
                    @endif
                </li>
            @endforeach
        </ul>
    @endif


    <!-- Abonnements -->
    <h2>Abonnements</h2>
    <ul>
        @forelse($user->suivis as $suivi)
            <li>{{ $suivi->name }}</li>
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
