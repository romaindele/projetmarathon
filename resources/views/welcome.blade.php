
<x-layout.app :title="'Nos recommandations'">

<div class="recommendations">
    <h1>Nos recommandations</h1>

    @if($articles->isEmpty())
        <p>Aucun article disponible</p>
    @else
        <ul class="article-list">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </ul>

        <div class="plusarticle">
        <a href="{{ route('articles.index') }}" class="j">Voir plus d'articles →</a>
        </div>
    @endif
</div>
</div>

</x-layout.app>
