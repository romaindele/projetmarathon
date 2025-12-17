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

    <script>
        const prevBtn = document.getElementById('prev');
        const nextBtn = document.getElementById('next');
        const wrapper = document.querySelector('.article-wrapper');

        const scrollAmount = 300; // pixels à scroller à chaque clic

        prevBtn.addEventListener('click', () => {
            wrapper.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        });

        nextBtn.addEventListener('click', () => {
            wrapper.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        });
    </script>

</x-layout.app>
