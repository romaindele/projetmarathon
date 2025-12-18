<x-layout.app>

<div class="person">
    <!-- Avatar + nom -->
    
    <div class="avatar-wrapper">
    <video autoplay muted loop playsinline>
        <source src="{{ asset('storage/images/auteurs-rond.mp4') }}" type="video/mp4">
    </video>
    <img src="{{ $user->avatar ?: Vite::asset('resources/images/no-profile-picture.png') }}"
    alt="Avatar" style="width:100px; border-radius:50%;">

</div>

   
    <h1>Profil de {{ $user->name }}</h1>

    <div class="suivi">
    <p class="pers">Followers : {{ $suiveurs_count }} &nbsp; Abonnements : {{ $suivis_count }}</p>
    </div>

    <a class="b" href="{{ route('profile.edit') }}">Modifier mon profil</a>

    <hr>

    <!-- Articles en brouillon -->
    <h2 class="pers-rose">Articles en cours de rédaction</h2>
    @forelse($user->brouillons as $article)
        <x-article-card :article="$article" />
    @empty
        <p class="pers">Aucun article en cours.</p>
    @endforelse

    <hr>

    <!-- Articles aimés -->
    <h2 class="pers-rose">Articles aimés</h2>
    @if($articles_likes->isEmpty())
        <p class="pers">Aucun article aimé</p>
    @else
        <ul class="pers">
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
    <h2 class="pers-rose">Rythme préféré</h2>
    @if($rythmePref)
        <p class="pers">{{ $rythmePref }}</p>
    @else
        <p class="pers">Aucun rythme préféré</p>
    @endif

    <hr>

    <!-- Profils recommandés -->
    <h2 class="pers-rose">Profils recommandés</h2>
    @if($utilisateursRecommandes->isEmpty())
        <p class="pers">Aucune recommandation pour le moment.</p>
    @else
        <ul class="pers">
            @foreach($utilisateursRecommandes as $u)
                <li class="j-txt">
                    <a href="{{ route('users.show', $u->id) }}">
                        {{ $u->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <hr>

    <!-- Abonnements -->
    <h2 class="pers-rose">Abonnements</h2>
    <ul class="pers">
        @forelse($user->suivis as $suivi)
            <li>
                <a class="j-txt" href="{{ route('users.show', $suivi->id) }}">
                    {{ $suivi->name }}
                </a>
            </li>
        @empty
            <li>Vous ne suivez personne.</li>
        @endforelse
    </ul>

    <!-- Abonnés -->
    <h2 class="pers-rose">Abonnés</h2>
    <ul class="pers">
        @forelse($user->suiveurs as $suiveur)
            <li class="j-txt">{{ $suiveur->name }}</li>
        @empty
            <li>Vous n'avez pas d'abonnés.</li>
        @endforelse
    </ul>
</div>
</x-layout.app>
