<button
        type="button"
        onclick="toggleFollow({{ $user->id }})"
>
    {{ auth()->user()->suivis->contains($user->id)
        ? 'Se désabonner'
        : 'Suivre'
    }}
</button>

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    function toggleFollow(userId) {
        fetch(`/users/${userId}/follow`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .content,
                'Accept': 'application/json'
            }
        }).then(() => location.reload());
    }
</script>

