@extends("layout.app")

@section('contenu')

    <div class="article">

        <h1>{{ $article->titre }}</h1>


        <p>
            Écrit par <strong>{{ $article->editeur->name }}</strong>

            • {{ $article->created_at->format('d/m/Y') }}
        </p>


        <img src="{{ asset('storage/' . $article->image) }}" alt="Image de l'article">


        <h3>Résumé</h3>
        <p>{{ $article->resume }}</p>


        <h3>Article</h3>
        <p>{!! nl2br(e($article->texte)) !!}</p>


        @if($article->media)
            <h3>Média</h3>
            <a href="{{ $article->media }}" target="_blank">Voir le média</a>
        @endif

        <h3>Caractéristiques</h3>
        <ul>
            <li><strong>Rythme :</strong> {{ $article->rythme->libelle }}</li>
            <li><strong>Accessibilité :</strong> {{ $article->accessibilite->libelle }}</li>
        </ul>


        <h3>Conclusion</h3>
        <p>{{ $article->conclusion->texte }}</p>


        <p>👁 {{ $article->nb_vues }} vues</p>


        <button>J’aime</button>


        <h3>Commentaires</h3>
        <p>Aucun commentaire pour le moment.</p>

    </div>

@endsection
