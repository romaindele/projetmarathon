<x-layout.app title="Auteurs">

    <h1>🎼 Auteurs d’articles</h1>

    {{-- Filtres --}}
    <form method="GET" action="{{ route('users.index') }}" style="margin-bottom:1.5rem;">
        <input
                type="text"
                name="search"
                placeholder="Rechercher par nom"
                value="{{ request('search') }}"
        >

        <select name="conclusion_id">
            <option value="">Toutes les conclusions</option>
            @foreach($conclusions as $conclusion)
                <option value="{{ $conclusion->id }}"
                        @selected(request('conclusion_id') == $conclusion->id)>
                    {{ $conclusion->texte }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filtrer</button>
    </form>

    {{-- Liste des auteurs --}}
    @forelse($users as $user)
        <x-author-card :user="$user" />
    @empty
        <p>Aucun auteur trouvé.</p>
    @endforelse

</x-layout.app>
