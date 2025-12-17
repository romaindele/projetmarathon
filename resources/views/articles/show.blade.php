<x-layout.app :title="$article->titre">
    <article class="container">

        {{-- Image principale --}}
        @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}"
                 alt="Image de l'article"
                 style="max-width:100%; height:auto;">
        @endif

        {{-- Audio --}}
        @if($article->media)
            <audio controls style="width:100%">
                <source src="{{ asset('storage/' . $article->media) }}" type="audio/mpeg">
                Votre navigateur ne supporte pas l’audio.
            </audio>
        @endif

        <h1>{{ $article->titre }}</h1>

        <p>
            Écrit par <strong>{{ optional($article->editeur)->name ?? 'Auteur inconnu' }}</strong>
            • {{ $article->created_at->format('d/m/Y') }}
        </p>

        <div>
            {!! $article->texte !!}
        </div>

        <h3>Résumé</h3>
        <p>{{ $article->resume }}</p>

        <h3>Caractéristiques</h3>
        <div class="caracteristiques">

            {{-- Rythme --}}
            @if($article->rythme)
                <p>
                    @if($article->rythme->image)
                        <img src="{{ asset('storage/' . $article->rythme->image) }}"
                             alt="Rythme"
                             style="width:40px">
                    @endif
                    <strong>Rythme :</strong>
                    <a href="{{ route('articles.byRythme', $article->rythme->id) }}">
                        {{ $article->rythme->texte }} {{-- Changé de libelle à texte selon ton SQL --}}
                    </a>
                </p>
            @endif

            {{-- Accessibilité --}}
            @if($article->accessibilite)
                <p>
                    @if($article->accessibilite->image)
                        <img src="{{ asset('storage/' . $article->accessibilite->image) }}"
                             alt="Accessibilité"
                             style="width:40px">
                    @endif
                    <strong>Accessibilité :</strong>
                    <a href="{{ route('articles.byAccessibilite', $article->accessibilite->id) }}">
                        {{ $article->accessibilite->libelle ?? $article->accessibilite->texte }} {{-- Teste libelle ou texte --}}
                    </a>
                </p>
            @endif
        </div>

        {{-- Conclusion --}}
        @if($article->conclusion)
            <h3>Conclusion</h3>
            <p>
                <a href="{{ route('articles.byConclusion', $article->conclusion->id) }}">
                    {{ $article->conclusion->texte }}
                </a>
            </p>
        @endif

        <p>👁 {{ $article->nb_vues }} vues</p>

        <h3>Réactions</h3>
        <p>
            👍 {{ $article->likes->where('pivot.nature', 'like')->count() }}
            👎 {{ $article->likes->where('pivot.nature', 'dislike')->count() }}
        </p>

        <h3>Avis</h3>
        @forelse($article->avis as $avis)
            <div class="avis">
                <strong>{{ $avis->user->name }}</strong>
                <p>{{ $avis->contenu }}</p>
            </div>
        @empty
            <p>Aucun avis pour le moment.</p>
        @endforelse

        <h3>📚 Articles similaires</h3>
        @forelse($articlesSimilaires as $similaire)
            <x-article-card :article="$similaire"/>
        @empty
            <p>Aucun article similaire.</p>
        @endforelse

    </article>
</x-layout.app>