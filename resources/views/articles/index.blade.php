<x-layout.app :title="'Liste des articles'">
    <section class="articles-section">
        <h1>Liste des articles</h1>

        <div class="articles-container">

        <button class="arrow left" id="prev">&#10094;</button>
        <div class="article-wrapper">
            @forelse($articles as $article)
                <x-article-card :article="$article" />
            @empty
                <p>Aucun article disponible.</p>
            @endforelse
        </div>
        <button class="arrow right" id="next">&#10095;</button>
            <a href="{{ route('articles.create') }}"
               class="inline-block bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
                ➕ Ajouter un article
            </a>
        </div>


    </section>
</x-layout.app>
