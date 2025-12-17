<div class="article-card" style="padding:15px; margin-bottom:20px; border: 1px solid #ddd; border-radius: 8px; display: flex; gap: 20px; align-items: start;">

    <div>
        {{-- Image de l'article avec chemin storage --}}
        @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}"
                 alt="Image de {{ $article->titre }}"
                 style="width:200px; height:auto; border-radius: 4px;">
        @else
            <div style="width:200px; height:120px; background:#eee; display:flex; align-items:center; justify-content:center;">
                Pas d'image
            </div>
        @endif
    </div>

    <div>
        <h2 style="margin-top: 0;">{{ $article->titre }}</h2>

        <p>{{ $article->resume }}</p>

        <p style="font-size: 0.9rem; color: #666;">
            Auteur : <strong>{{ $article->editeur->name ?? 'Anonyme' }}</strong> <br>
            Date : {{ $article->created_at->format('d/m/Y') }} <br>
            👁 {{ $article->nb_vues }} vues
            {{-- Badge pour tes brouillons si tu es connecté --}}
            @auth
                @if($article->user_id === Auth::id() && !$article->en_ligne)
                    <span style="color: #e67e22; font-weight: bold; margin-left: 10px;">[Brouillon]</span>
                @endif
            @endauth
        </p>

        <p style="font-size: 0.9rem;">
            @if($article->rythme)
                <strong>Rythme :</strong> {{ $article->rythme->texte }} |
            @endif

            @if($article->accessibilite)
                <strong>Accessibilité :</strong> {{ $article->accessibilite->texte }} |
            @endif

            @if($article->conclusion)
                <strong>Conclusion :</strong> {{ $article->conclusion->texte }}
            @endif
        </p>

        {{-- Lien vers l'article --}}
        <a href="{{ route('articles.show', $article) }}" class="j" style="display: inline-block; margin-top: 10px; color: #007bff; text-decoration: none; font-weight: bold;">
            Lire l’article →
        </a>
    </div>

</div>