@auth
@if(Auth::id() !== $user->id)
<form method="POST" action="{{ route('users.follow', $user->id) }}">
    @csrf
    <button type="submit">
        {{ $estSuivi ? 'Se désabonner' : 'Suivre' }}
    </button>
</form>
@endif
@endauth
