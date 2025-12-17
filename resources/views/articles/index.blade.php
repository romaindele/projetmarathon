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
        </div>


    </section>
</x-layout.app>


