<div class="article-card" style="padding:15px; margin-bottom:20px">

    <div>
    {{-- Image --}}
        <img
                src="{{ file_exists(public_path('storage/' . $article->image)) ? asset('storage/' . $article->image) : (file_exists(public_path($article->image)) ? asset($article->image) : asset('images/default.jpg')) }}"
                alt="Image de l'article"
                style="max-width:100%; height:auto;"
        >S

    </div>
    <div>
    <h2>{{ $article->titre }}</h2>

    <p>{{ $article->resume }}</p>

    <p>
        Auteur : {{ $article->editeur->name }} <br>
        Date de création : {{ $article->created_at->format('d/m/Y') }} <br>
        {{ $article->nb_vues }} vues
    </p>

    <p>
        @if($article->rythme)
            <strong>Rythme :</strong> {{ $article->rythme->id }} |
        @endif

        @if($article->accessibilite)
            <strong>Accessibilité :</strong> {{ $article->accessibilite->id}} |
        @endif

        @if($article->conclusion)
            <strong>Conclusion :</strong> {{ $article->conclusion->id }}
        @endif
    </p>

    {{-- Lien --}}
    <a href="{{ route('articles.show', $article) }}" class="j">
        Lire l’article →
    </a>
    </div>

</div>
