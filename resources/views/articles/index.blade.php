@extends("layout.app")

@section('contenu')

    <h1>Liste des articles</h1>

    @forelse($articles as $article)
        <x-article-card :article="$article" />
    @empty
        <p>Aucun article disponible.</p>
    @endforelse

@endsection
