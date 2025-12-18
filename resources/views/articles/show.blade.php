<x-layout.app :title="$article->titre">
    <article class="container">

    <div class="banner" >

        <img class="banner-art" src="{{asset('storage/images/Banner-accueil.jpg')}}">

        <div class="visualizer" id="visualizer">
            <span style="--i:1"></span><span style="--i:2"></span><span style="--i:3"></span><span style="--i:4"></span><span style="--i:5"></span>
            <span style="--i:6"></span><span style="--i:7"></span><span style="--i:8"></span><span style="--i:9"></span><span style="--i:10"></span>
            <span style="--i:11"></span><span style="--i:12"></span><span style="--i:13"></span><span style="--i:14"></span><span style="--i:15"></span>
            <span style="--i:16"></span><span style="--i:17"></span><span style="--i:18"></span><span style="--i:19"></span><span style="--i:20"></span>
            <span style="--i:21"></span><span style="--i:22"></span><span style="--i:23"></span><span style="--i:24"></span><span style="--i:25"></span>
            <span style="--i:26"></span><span style="--i:27"></span><span style="--i:28"></span><span style="--i:29"></span><span style="--i:30"></span>
            <span style="--i:31"></span><span style="--i:32"></span>
            <span style="--i:33"></span><span style="--i:34"></span><span style="--i:35"></span><span style="--i:36"></span><span style="--i:37"></span>
            <span style="--i:38"></span><span style="--i:39"></span><span style="--i:40"></span><span style="--i:41"></span><span style="--i:42"></span>
            <span style="--i:43"></span><span style="--i:44"></span><span style="--i:45"></span><span style="--i:46"></span><span style="--i:47"></span>
            <span style="--i:48"></span><span style="--i:49"></span><span style="--i:50"></span><span style="--i:51"></span><span style="--i:52"></span>
            <span style="--i:53"></span><span style="--i:54"></span><span style="--i:55"></span><span style="--i:56"></span><span style="--i:57"></span>
            <span style="--i:58"></span><span style="--i:59"></span><span style="--i:60"></span><span style="--i:61"></span><span style="--i:62"></span>
            <span style="--i:63"></span><span style="--i:64"></span><span style="--i:65"></span><span style="--i:66"></span><span style="--i:67"></span>
            <span style="--i:68"></span><span style="--i:69"></span><span style="--i:70"></span><span style="--i:71"></span><span style="--i:72"></span>
       </div>
    </div>

        {{-- Audio --}}
        @if($article->media)
            <audio controls style="width:100%">
                <source src="{{ file_exists(public_path('storage/' . $article->media)) ? asset('storage/' . $article->media) : asset($article->media) }}" type="audio/mpeg">
                Votre navigateur ne supporte pas l’audio.
            </audio>

        @endif

    </banner>

    <div class="art">

    <div class="gch">
        <div class="article-solo">
        <h1>{{ $article->titre }}</h1>
        <p>
            Écrit par <strong>{{ optional($article->editeur)->name ?? 'Auteur inconnu' }}</strong>
            • Publié le {{ $article->created_at->format('d/m/Y à H:i') }}
            @if($article->updated_at->gt($article->created_at))
                • Modifié le {{ $article->updated_at->format('d/m/Y à H:i') }}
            @endif
        </p>

        <div>
            {!! $article->texte !!}
        </div>

        {{-- Résumé --}}
        <h3>Résumé</h3>
        <p>{{ $article->resume }}</p>

            <p>
                Auteur : <strong>{{ $article->editeur->name ?? 'Anonyme' }}</strong> <br>
                Date : {{ $article->created_at->format('d/m/Y') }} <br>
                👁 {{ $article->nb_vues }} vues
                {{-- Badge pour tes brouillons si tu es connecté --}}
                @auth
                    @if($article->user_id === Auth::id() && !$article->en_ligne)
                        <span>[Brouillon]</span>
                    @endif
                @endauth
            </p>

        {{-- Caractéristiques --}}
        <h3>Caractéristiques</h3>
        <div class="caracteristiques">
            <ul>
            @if($article->rythme)
                <p>
                    @if($article->rythme->image)
                        <img src="{{ asset('storage/' . $article->rythme->image) }}"
                             alt="Rythme"
                             style="width:40px">
                    @endif
                    <strong>Rythme :</strong>
                    <a href="{{ route('articles.byRythme', $article->rythme->id) }}">
                        {{ $article->rythme->texte }} {{-- Changé de libelle à texte selon ton SQL --}}
                    </a>
                </p>
            @endif
            @if($article->accessibilite)
                <p>
                    @if($article->accessibilite->image)
                        <img src="{{ asset('storage/' . $article->accessibilite->image) }}"
                             alt="Accessibilité"
                             style="width:40px">
                    @endif
                    <strong>Accessibilité :</strong>
                    <a href="{{ route('articles.byAccessibilite', $article->accessibilite->id) }}">
                        {{ $article->accessibilite->libelle ?? $article->accessibilite->texte }} {{-- Teste libelle ou texte --}}
                    </a>
                </p>
            @endif

        </ul>

        </div>
        {{-- Conclusion --}}
        @if($article->conclusion)
            <h3>Conclusion</h3>
            <p>
                <a href="{{ route('articles.byConclusion', $article->conclusion->id) }}">
                    {{ $article->conclusion->texte }}
                </a>
            </p>
        @endif


        {{-- Vues --}}
        <p>👁 {{ $article->nb_vues }} vues</p>

        {{-- Réactions --}}

        <h3>Réactions</h3>
        <div class="reaction">
            <p><img src="{{ Vite::asset('resources/images/Like.png') }}" width="20"> {{ $article->likes()->wherePivot('nature', 1)->count() }} likes</p>
            <p><img src="{{ Vite::asset('resources/images/Dislike.png') }}" width="20"> {{ $article->likes()->wherePivot('nature', 0)->count() }} dislikes</p>

        </div>
        {{-- Like / Dislike utilisateur --}}
        @auth
            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                <button type="submit" name="nature"
                        value="{{ optional($userVote)?->pivot?->nature === 1 ? 'remove' : 'like' }}">
                    {{ optional($userVote)?->pivot?->nature === 1 ? 'Je n’aime plus' : 'J’aime' }}
                </button>
            </form>

            <form method="POST" action="{{ route('articles.like', $article->id) }}" style="display:inline">
                @csrf
                <button type="submit" name="nature"
                        value="{{ optional($userVote)?->pivot?->nature === 0 ? 'remove' : 'dislike' }}">
                    {{ optional($userVote)?->pivot?->nature === 0 ? 'Je retire mon dislike' : 'Je n’aime pas' }}
                </button>
            </form>
        @endauth




            @can('update', $article)
                <form action="{{ route('articles.edit', $article) }}" method="GET" style="display:inline">
                    <button type="submit">
                        Modifier
                    </button>
                </form>
            @endcan

            @can('delete', $article)
                <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            @endcan

        </div>

        {{-- Formulaire de commentaire --}}
        <h3>Ajouter un commentaire</h3>
        @auth
            <form method="POST" action="{{ route('articles.comment', $article->id) }}">
                @csrf
                <textarea name="contenu" rows="4" placeholder="Écrire un commentaire..." required></textarea>
                <button type="submit">Commenter</button>
            </form>
        @else
            <p class="com">Vous devez être connecté pour commenter.</p>
        @endauth

        </div>

        <div class="avis-block">

        {{-- Image principale --}}
        @if($article->image)
            <img class="img-art" src="{{ file_exists(public_path('storage/' . $article->image))
        ? asset('storage/' . $article->image)
        : asset($article->image) }}"
                    alt="Image de {{ $article->titre }}">

        @endif
        
        <h3>Avis :</h3>
        @forelse($avis as $commentaire)
            <div class="avis" style="margin-bottom:1rem; padding:0.5rem; border-bottom:1px solid #ccc;">
                <strong>{{ $commentaire->user->name }}</strong>
                <span style="color:gray; font-size:0.9rem;">• {{ $commentaire->created_at->format('d/m/Y H:i') }}</span>
                <p>{{ $commentaire->contenu }}</p>
            </div>
        @empty
            <p>Aucun avis pour le moment.</p>
        @endforelse
        </div>

        </div>

        {{-- Boutons de gestion --}}

        {{-- Articles similaires --}}
        <h3>Articles similaires</h3>
        <ul class="article-list">
        @forelse($articlesSimilaires as $similaire)
            <x-article-card :article="$similaire"/>
        @empty
            <p>Aucun article similaire.</p>
        @endforelse
    </ul>

    </article>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-dark">
                    Êtes-vous sûr de vouloir supprimer l'article "<strong>{{ $article->titre }}</strong>" ? Cette action est irréversible.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


</x-layout.app>
