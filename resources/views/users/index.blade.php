<x-layout.app>
    <h1>Auteurs</h1>

    <ul>
        @forelse($users as $user)
            <li style="margin-bottom: 0.5rem;">
                <a href="{{ route('users.show', $user) }}">
                    {{ $user->name }}
                </a>
                <small>
                    ({{ $user->mes_articles_count }}
                    article{{ $user->mes_articles_count > 1 ? 's' : '' }})
                </small>
            </li>
        @empty
            <li>Aucun auteur pour le moment.</li>
        @endforelse
    </ul>

</x-layout.app>