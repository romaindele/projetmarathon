<x-layout.app :title="'Liste des articles'">

    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">Liste des articles</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($articles as $article)
                <x-article-card :article="$article" class="bg-white shadow-md rounded-lg p-4" />
            @empty
                <p class="col-span-full text-center text-gray-500">Aucun article disponible.</p>
            @endforelse
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('articles.create') }}"
               class="inline-block bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 transition">
                ➕ Ajouter un article
            </a>
        </div>
    </div>

</x-layout.app>
