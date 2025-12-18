@auth
    @if(Auth::id() !== $user->id)
        <form method="POST" action="{{ route('users.follow', $user->id) }}">
            @csrf
            <button type="submit">
                {{ auth()->user()->suivis->contains($user->id)
                    ? 'Se désabonner'
                    : 'Suivre'
                }}
            </button>
        </form>
    @endif
@endauth
