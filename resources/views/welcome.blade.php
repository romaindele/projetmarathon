@php
    use App\Models\Article;
    $articles = Article::inRandomOrder()->limit(3)->get();
@endphp


    <x-layout.app :title="'Nos recommandations'">
    <div class="recommendations">
        <h1>Nos recommandations</h1>

        @if($articles->isEmpty())
            <p>Aucun article disponible</p>
        @else
            <ul>
                @foreach($articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </ul>
        @endif
    </div>

    </x-layout.app>
