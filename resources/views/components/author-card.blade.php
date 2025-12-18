<div class="author-card" style="padding:1rem; border:1px solid #ddd; margin-bottom:1rem;">
    <h3>
        <a href="{{ route('users.show', $user) }}">
            {{ $user->name }}
        </a>
    </h3>

    <p>
        🎵 {{ $user->articles_actifs_count }}
        article{{ $user->articles_actifs_count > 1 ? 's' : '' }} actif{{ $user->articles_actifs_count > 1 ? 's' : '' }}
    </p>
</div>
