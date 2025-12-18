<x-layout.app title="Auteurs">

<section class="auteurs">
    <h1>Rechercher un auteur</h1>


    <div id="recherche-auteur">
    {{-- Formulaire de filtres --}}
    <form method="GET" action="{{ route('users.index') }}" style="margin-bottom:1.5rem; display:flex; gap:1rem; flex-wrap:wrap;">

        {{-- Recherche par nom --}}
        <input
                type="text"
                name="search"
                placeholder="Rechercher par nom"
                value="{{ request('search') }}"
        >

        {{-- Filtre conclusion --}}
        <select name="conclusion_id">
            <option value="">Toutes les conclusions</option>
            @foreach($conclusions as $conclusion)
                <option value="{{ $conclusion->id }}" @selected(request('conclusion_id') == $conclusion->id)>
                    {{ $conclusion->texte }}
                </option>
            @endforeach
        </select>

        {{-- Filtre accessibilité --}}
        <select name="accessibilite_id">
            <option value="">Toutes les accessibilités</option>
            @foreach($accessibilites as $accessibilite)
                <option value="{{ $accessibilite->id }}" @selected(request('accessibilite_id') == $accessibilite->id)>
                    {{ $accessibilite->texte ?? $accessibilite->libelle }}
                </option>
            @endforeach
        </select>

        {{-- Filtre rythme --}}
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
    </div>

    <h1> Tous les auteurs</h1>

    <div id="liste-auteurs">
    {{-- Liste des auteurs --}}
    <ul>
        @forelse($users as $user)
            <li style="margin-bottom: 0.5rem;">
                <a href="{{ route('users.show', $user) }}">
                    {{ $user->name }}
                </a>
                <small>
                    ({{ $user->mes_articles_count }}
                    article{{ $user->mes_articles_count > 1 ? 's' : '' }} actif{{ $user->mes_articles_count > 1 ? 's' : '' }})
                </small>
            </li>
        @empty
            <li>Aucun auteur trouvé.</li>
        @endforelse
    </ul>
    </div>
</section>
</x-layout.app>
