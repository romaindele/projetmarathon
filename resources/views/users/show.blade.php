<x-layout.app>
<<<<<<< HEAD
    <div class="person">
        <img src="{{ $user->avatar }}"
=======
    <img src="{{ asset($user->avatar) }}"
>>>>>>> origin/dev
         alt="Avatar" style="width:100px; border-radius:50%;">

    <h1>Profil de {{ $user->name }}</h1>

    <div class="suivi">
    <p class="pers">Followers : {{ $suiveurs_count }} &nbsp; Abonnements : {{ $suivis_count }}</p> 
    </div>

    @if(Auth::check() && Auth::id() !== $user->id)
        <x-follow-button :user="$user" />
    @endif

    <hr>

    <h2 class="pers">Articles aimés</h2>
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

    <h2 class="pers">Rythme préféré</h2>
    <p class="pers">{{ $rythmePref ?? 'Aucun rythme préféré' }}</p>
</div>
</div>
</x-layout.app>
