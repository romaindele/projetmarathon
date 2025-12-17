@extends("layout.app")

@section('contenu')

    <div class="article">

        <h1>{{ $article->titre }}</h1>

        <p>
            Écrit par <strong>{{ $article->editeur->name }}</strong>
            • {{ $article->created_at->format('d/m/Y') }}
        </p>

        <img src="{{ asset('storage/' . $article->image) }}" alt="Image de l'article">

        <h3>Résumé</h3>
        <p>{{ $article->resume }}</p>

        <h3>Article</h3>
        <p>{!! nl2br(e($article->texte)) !!}</p>

        @if($article->media)
            <h3>Média</h3>
            <a href="{{ $article->media }}" target="_blank">Voir le média</a>
        @endif

        <h3>Caractéristiques</h3>
        <ul>
            <li><strong>Rythme :</strong> {{ $article->rythme->libelle }}</li>
            <li><strong>Accessibilité :</strong> {{ $article->accessibilite->libelle }}</li>
        </ul>

        <h3>Conclusion</h3>
        <p>{{ $article->conclusion->texte }}</p>

        <p>👁 {{ $article->nb_vues }} vues</p>

        <!-- Likes / Dislikes -->
        <p>👍 {{ $article->likesCount() }} likes</p>
        <p>👎 {{ $article->dislikesCount() }} dislikes</p>

        @auth
            @php
                $userVote = Auth::user()->likes->where('id', $article->id)->first();
                $userVoteNature = $userVote ? $userVote->pivot->nature : null;
            @endphp

            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                @if($userVoteNature === 'like')
                    <button type="submit" name="nature" value="remove">Je n’aime plus</button>
                @else
                    <button type="submit" name="nature" value="like">J’aime</button>
                @endif
            </form>

            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                @if($userVoteNature === 'dislike')
                    <button type="submit" name="nature" value="remove">Je retire mon dislike</button>
                @else
                    <button type="submit" name="nature" value="dislike">Je n’aime pas</button>
                @endif
            </form>
        @endauth

    </div>

@endsection
