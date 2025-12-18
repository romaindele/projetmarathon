<x-layout.app :title="$article->titre">
    <article class="container">

        {{-- Image principale --}}
        @if($article->image)
            <img src="{{ file_exists(public_path('storage/' . $article->image))
        ? asset('storage/' . $article->image)
        : asset($article->image) }}"
                    alt="Image de {{ $article->titre }}">

        @endif

        {{-- Audio --}}
        @if($article->media)
            <audio controls style="width:100%">
                <source src="{{ file_exists(public_path('storage/' . $article->media)) ? asset('storage/' . $article->media) : asset($article->media) }}" type="audio/mpeg">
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

        {{-- Résumé --}}
        <h3>Résumé</h3>
        <p>{{ $article->resume }}</p>

        {{-- Caractéristiques --}}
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
            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                <button type="submit" name="nature"
                        value="{{ optional($userVote)?->pivot?->nature === 1 ? 'remove' : 'like' }}">
                    {{ optional($userVote)?->pivot?->nature === 1 ? 'Je n’aime plus' : 'J’aime' }}
                </button>
            </form>

            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                <button type="submit" name="nature"
                        value="{{ optional($userVote)?->pivot?->nature === 0 ? 'remove' : 'dislike' }}">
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

        <button type="button" data-bs-toggle="modal" data-bs-target="#deleteModal">
            Supprimer l'article
        </button>

        <form action="{{ route('articles.edit', $article->id) }}" method="GET" style="display:inline">
            <button type="submit">
                Modifier l'article
            </button>
        </form>

        {{-- Articles similaires --}}
        <h3>📚 Articles similaires</h3>
        @forelse($articlesSimilaires as $similaire)
            <x-article-card :article="$similaire"/>
        @empty
            <p>Aucun article similaire.</p>
        @endforelse

    </article>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-dark">
                    Êtes-vous sûr de vouloir supprimer l'article "<strong>{{ $article->titre }}</strong>" ? Cette action est irréversible.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-layout.app>
