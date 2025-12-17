@extends("layout.app")

@section('contenu')

    <article class="container">

        <img src="{{ asset('storage/' . $article->image) }}" alt="Image de l'article" style="max-width:100%; height:auto;">
        <audio controls style="width:100%">
            <source src="{{ $article->media }}" type="audio/mpeg">
            Votre navigateur ne supporte pas l’audio.
        </audio>

        <h1>{{ $article->titre }}</h1>

        <p>
            Écrit par <strong>{{ optional($article->editeur)->name ?? 'Auteur inconnu' }}</strong>
            • {{ $article->created_at->format('d/m/Y') }}
        </p>

        <p>{!! $article->texte !!}</p>



        <h3>Caractéristiques</h3>
        <div class="caracteristiques">
            @if($article->rythme->image)
                <img src="{{ asset('storage/' . $article->rythme->image) }}" alt="Rythme" style="width:50px">
            @endif
            <strong>Rythme :</strong> {{ $article->rythme->libelle }}

            @if($article->accessibilite->image)
                <img src="{{ asset('storage/' . $article->accessibilite->image) }}" alt="Accessibilité" style="width:50px">
            @endif
            <strong>Accessibilité :</strong> {{ $article->accessibilite->libelle }}
        </div>

        <h3>Conclusion</h3>
        <p>{{ $article->conclusion->texte }}</p>

        <p>👁 {{ $article->nb_vues }} vues</p>

        <h3>Réactions</h3>
        <p>
            👍 {{ $article->likes->where('pivot.nature', 'like')->count() }}
            👎 {{ $article->likes->where('pivot.nature', 'dislike')->count() }}
        </p>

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

@endsection
