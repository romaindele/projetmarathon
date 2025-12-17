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
            <ul>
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

            @if($article->media)
                <li>
                    <strong>Média :</strong> <a href="{{ $article->media }}" target="_blank">Voir le média</a>
                </li>
            @endif
        </ul>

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

        {{-- Vues --}}
        <p>👁 {{ $article->nb_vues }} vues</p>

        {{-- Réactions --}}
        <h3>Réactions</h3>
        <p>👍 {{ $article->likesCount() }} likes</p>
        <p>👎 {{ $article->dislikesCount() }} dislikes</p>

        {{-- Like / Dislike utilisateur --}}
        @auth
            @php
                $userVote = $article->likes->firstWhere('id', auth()->id());
            @endphp

            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                <button type="submit" name="nature" value="{{ optional($userVote)?->pivot?->nature === 1 ? 'remove' : 'like' }}">
                    {{ optional($userVote)?->pivot?->nature === 1 ? 'Je n’aime plus' : 'J’aime' }}
                </button>
            </form>

            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                <button type="submit" name="nature" value="{{ optional($userVote)?->pivot?->nature === 0 ? 'remove' : 'dislike' }}">
                    {{ optional($userVote)?->pivot?->nature === 0 ? 'Je retire mon dislike' : 'Je n’aime pas' }}
                </button>
            </form>
        @endauth

        {{-- Formulaire de commentaire --}}
        <h3>Ajouter un commentaire</h3>
        @auth
            <form method="POST" action="{{ route('articles.comment', $article->id) }}">
                @csrf
                <textarea name="contenu" rows="4" placeholder="Écrire un commentaire..." required></textarea>
                <button type="submit">Commenter</button>
            </form>
        @else
            <p>Vous devez être connecté pour commenter.</p>
        @endauth

        <h3>Avis :</h3>
        @forelse($avis as $commentaire)
            <div class="avis" style="margin-bottom:1rem; padding:0.5rem; border-bottom:1px solid #ccc;">
                <strong>{{ $commentaire->user->name }}</strong>
                <span style="color:gray; font-size:0.9rem;">• {{ $commentaire->created_at->format('d/m/Y H:i') }}</span>
                <p>{{ $commentaire->contenu }}</p>
            </div>
        @empty
            <p>Aucun avis pour le moment.</p>
        @endforelse


        {{-- Articles similaires --}}
        <h3>📚 Articles similaires</h3>
        @forelse($articlesSimilaires as $similaire)
            <x-article-card :article="$similaire"/>
        @empty
            <p>Aucun article similaire.</p>
        @endforelse

    </article>
</x-layout.app>
