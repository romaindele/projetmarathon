<div class="article-card" style="padding:15px; margin-bottom:20px; border: 1px solid #ddd; border-radius: 8px; display: flex; gap: 20px; align-items: start;">

    <div>
        {{-- Image de l'article avec chemin storage --}}
        @if($article->image)
            <img src="{{ file_exists(public_path('storage/' . $article->image))
        ? asset('storage/' . $article->image)
        : asset($article->image) }}"
                    alt="Image de {{ $article->titre }}"
                    style="width:200px; height:auto; border-radius:4px;"
            >

        @else
            <div style="width:200px; height:120px; background:#eee; display:flex; align-items:center; justify-content:center;">
                Pas d'image
            </div>
        @endif
    </div>

    <div>
        <h2 style="margin-top: 0;">{{ $article->titre }}</h2>

        <p>{{ $article->resume }}</p>

        <p>
            Auteur : <strong>{{ $article->editeur->name ?? 'Anonyme' }}</strong> <br>
            Date : {{ $article->created_at->format('d/m/Y') }} <br>
            👁 {{ $article->nb_vues }} vues
            {{-- Badge pour tes brouillons si tu es connecté --}}
            @auth
                @if($article->user_id === Auth::id() && !$article->en_ligne)
                    <span>[Brouillon]</span>
                @endif
            @endauth
        </p>

    <p>
        @if($article->rythme)
            <strong>Rythme :</strong> {{ $article->rythme->texte }} |
        @endif

        @if($article->accessibilite)
            <strong>Accessibilité :</strong> {{ $article->accessibilite->texte}} |
        @endif

        @if($article->conclusion)
            <strong>Conclusion :</strong> {{ $article->conclusion->texte }}
        @endif
    </p>

    {{-- Lien --}}
    <a href="{{ route('articles.show', $article) }}" class="j">
        Lire l’article →
    </a>
    </div>

</div>
