<div class="article-card" style="border:1px solid #ccc; padding:15px; margin-bottom:20px">

    {{-- Image --}}
    <img src="{{ asset('storage/' . $article->image) }}"
         alt="Image de l'article"
         style="width:200px; height:auto;">

    {{-- Titre --}}
    <h2>{{ $article->titre }}</h2>

    {{-- Résumé --}}
    <p>{{ $article->resume }}</p>

    {{-- Infos --}}
    <p>
        ✍ {{ $article->editeur->name }} <br>
        🕒 {{ $article->created_at->format('d/m/Y') }} <br>
        👁 {{ $article->nb_vues }} vues
    </p>

    {{-- Caractéristiques --}}
    <p>
        <strong>Rythme :</strong> {{ $article->rythme->libelle }} |
        <strong>Accessibilité :</strong> {{ $article->accessibilite->libelle }}
    </p>

    {{-- Lien --}}
    <a href="{{ route('articles.show', $article) }}">
        Lire l’article →
    </a>

</div>
