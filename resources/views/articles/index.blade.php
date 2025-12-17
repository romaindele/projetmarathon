<x-layout.app :title="'Liste des articles'">
    <h1>Liste des articles</h1>

    @forelse($articles as $article)
        <x-article-card :article="$article" />
    @empty
        <p>Aucun article disponible.</p>
    @endforelse
</x-layout.app>
