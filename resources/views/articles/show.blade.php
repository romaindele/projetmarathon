<x-layout.app :title="$article->titre">
    <article class="container">

        <img src="{{ $article->image}}" alt="Image de l'article" style="max-width:100%; height:auto;">
        <audio controls style="width:100%">
            <source src="{{ $article->media }}" type="audio/mpeg">
            Votre navigateur ne supporte pas l’audio.
        </audio>

        <h1>{{ $article->titre }}</h1>

        <p>
            Écrit par <strong>{{ optional($article->editeur)->name ?? 'Auteur inconnu' }}</strong>
            Écrit par <strong>{{ $article->editeur->name }}</strong>
            • {{ $article->created_at->format('d/m/Y') }}
        </p>

        <p>{!! $article->texte !!}</p>
        <img src="{{ asset('storage/' . $article->image) }}" alt="Image de l'article">

        <h3>Résumé</h3>
        <p>{{ $article->resume }}</p>


        <h3>Article</h3>
        <p>{!! nl2br(e($article->texte)) !!}</p>

        <h3>Caractéristiques</h3>
        <div class="caracteristiques">
            @if($article->rythme->image)
                <img src="{{ asset('storage/' . $article->rythme->image) }}" alt="Rythme" style="width:50px">
            @endif
            <strong>Rythme :</strong> {{ $article->rythme->libelle }}
        @if($article->media)
            <h3>Média</h3>
            <a href="{{ $article->media }}" target="_blank">Voir le média</a>
        @endif

            @if($article->accessibilite->image)
                <img src="{{ asset('storage/' . $article->accessibilite->image) }}" alt="Accessibilité" style="width:50px">
            @endif
            <strong>Accessibilité :</strong> {{ $article->accessibilite->libelle }}
        </div>

        <h3>Caractéristiques</h3>
        <ul>
            <li><strong>Rythme :</strong> {{ $article->rythme->libelle }}</li>
            <li><strong>Accessibilité :</strong> {{ $article->accessibilite->libelle }}</li>
        </ul>

        <h3>Conclusion</h3>
        <p>{{ $article->conclusion->texte }}</p>

        <p>👁 {{ $article->nb_vues }} vues</p>

        <h3>Réactions</h3>

        <!-- Likes / Dislikes -->
        <p>👍 {{ $article->likesCount() }} likes</p>
        <p>👎 {{ $article->dislikesCount() }} dislikes</p>

        @auth
            @php
                $userVote = Auth::user()->likes->where('id', $article->id)->first();
                $userVoteNature = $userVote ? $userVote->pivot->nature : null;
            @endphp

            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                @if($userVoteNature === 'like')
                    <button type="submit" name="nature" value="remove">Je n’aime plus</button>
                @else
                    <button type="submit" name="nature" value="like">J’aime</button>
                @endif
            </form>

            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                @if($userVoteNature === 'dislike')
                    <button type="submit" name="nature" value="remove">Je retire mon dislike</button>
                @else
                    <button type="submit" name="nature" value="dislike">Je n’aime pas</button>
                @endif
            </form>
        @endauth

    </div>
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
