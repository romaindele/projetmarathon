
<x-layout.app :title="'Nos recommandations'">

 <div class="video-bg">
    <video autoplay muted loop playsinline height="200" width="100%">
        <source src="{{asset('/images/banner-accueil.mp4') }}" type="video/mp4">
        <!-- fallback -->
    </video>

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
