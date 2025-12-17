<x-layout.app :title="$article->titre">
    <article class="container">

        {{-- Image principale --}}
        <img src="{{ asset($article->image) }}" alt="Image de l'article" style="max-width:100%; height:auto;">

        {{-- Audio --}}
        @if($article->media)
            <audio controls style="width:100%">
                <source src="{{ $article->media }}" type="audio/mpeg">
                Votre navigateur ne supporte pas l’audio.
            </audio>
        @endif

        <h1>{{ $article->titre }}</h1>

        <p>
            Écrit par <strong>{{ optional($article->editeur)->name ?? 'Auteur inconnu' }}</strong>
            • {{ $article->created_at->format('d/m/Y') }}
        </p>

        {{-- Texte de l'article --}}
        <p>{!! $article->texte !!}</p>

        {{-- Résumé --}}
        <h3>Résumé</h3>
        <p>{{ $article->resume }}</p>

        {{-- Caractéristiques --}}
        <h3>Caractéristiques</h3>
        <div class="caracteristiques">
            @if($article->rythme)
                <p>
                    @if($article->rythme->image)
                        <img src="{{ asset('storage/' . $article->rythme->image) }}" alt="Rythme" style="width:50px">
                    @endif
                    <strong>Rythme :</strong>
                    <a href="{{ route('articles.byRythme', $article->rythme->id) }}">
                        {{ $article->rythme->texte }}
                    </a>
                </p>
            @endif
            <strong>Rythme :</strong> {{ $article->rythme->libelle }}

            @if($article->accessibilite)
                <p>
                    @if($article->accessibilite->image)
                        <img src="{{ asset('storage/' . $article->accessibilite->image) }}" alt="Accessibilité" style="width:50px">
                    @endif
                    <strong>Accessibilité :</strong>
                    <a href="{{ route('articles.byAccessibilite', $article->accessibilite->id) }}">
                        {{ $article->accessibilite->texte }}
                    </a>
                </p>
            @endif
        </div>

            @if($article->media)
                <li>
                    <strong>Média :</strong> <a href="{{ $article->media }}" target="_blank">Voir le média</a>
                </li>
            @endif
        </ul>

        {{-- Conclusion --}}
        @if($article->conclusion)
            <h3>Conclusion</h3>
            <a href="{{ route('articles.byConclusion', $article->conclusion->id) }}">
                {{ $article->conclusion->texte }}
            </a>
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
                @php
                    $userVote = $article->likes->firstWhere('id', auth()->id());
                @endphp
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

        {{-- Avis --}}
        <h3>Avis :</h3>
        @forelse($article->avis as $avis)
            <div class="avis">
                <strong>{{ $avis->user->name }} :</strong>
                <p>{{ $avis->contenu }}</p>
            </div>
        @empty
            <p>Aucun avis pour le moment.</p>
        @endforelse

        <h3>📚 Articles similaires</h3>
        @forelse($articlesSimilaires as $similaire)
            <x-article-card :article="$similaire" />
        @empty
            <p>Aucun article similaire.</p>
        @endforelse

    </article>
</x-layout.app>
