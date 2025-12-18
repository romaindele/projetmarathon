@php
    use App\Models\Article;
@endphp

<x-layout.app :title="'Page utilisateur'">
    <h1>La page d'un utilisateur</h1>
    <p>Voici le contenu lié à cet utilisateur.</p>

    @php
        $articles = Article::inRandomOrder()->limit(3)->get();
    @endphp

    @if($articles->count())
        <ul>
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </ul>
    @endif
</x-layout.app>
