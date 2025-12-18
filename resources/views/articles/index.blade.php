<x-layout.app :title="'Liste des articles'">
    <section class="articles-section">
        <h1>Liste des articles</h1>

        <form method="GET" action="{{ route('articles.index') }}" class="filters-form" style="margin-bottom:1rem; display:flex; gap:0.5rem; flex-wrap:wrap;">
            <input type="text" name="search" placeholder="Rechercher par titre" value="{{ request('search') }}">

            <select name="conclusion_id">
                <option value="">Toutes les conclusions</option>
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}" @selected(request('conclusion_id') == $conclusion->id)>
                        {{ $conclusion->texte }}
                    </option>
                @endforeach
            </select>

            <select name="accessibilite_id">
                <option value="">Toutes les accessibilités</option>
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}" @selected(request('accessibilite_id') == $accessibilite->id)>
                        {{ $accessibilite->libelle ?? $accessibilite->texte }}
                    </option>
                @endforeach
            </select>

            <select name="rythme_id">
                <option value="">Tous les rythmes</option>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" @selected(request('rythme_id') == $rythme->id)>
                        {{ $rythme->texte }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Filtrer</button>
        </form>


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
