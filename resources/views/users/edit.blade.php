<x-layout.app>
    <h1>Modifier mon profil</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Nom -->
        <label for="name">Nom :</label><br>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name')
        <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <!-- Email -->
        <label for="email">Email :</label><br>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        @error('email')
        <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <!-- Mot de passe -->
        <label for="password">Nouveau mot de passe :</label><br>
        <input type="password" id="password" name="password" placeholder="Laissez vide pour ne pas changer">
        @error('password')
        <p style="color:red;">{{ $message }}</p>
        @enderror
        <br><br>

        <label for="password_confirmation">Confirmer mot de passe :</label><br>
        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmation">
        <br><br>

        <!-- Avatar -->
        <label>Avatar actuel :</label><br>
        <img src="{{ $user->avatar ? $user->avatar : Vite::asset('resources/images/no-profile-picture.png') }}"
             alt="Avatar">
        <label for="avatar">Changer l'avatar :</label><br>
        <input type="file" id="avatar" name="avatar">
        @error('avatar')
        <p style="color:red;">{{ $message }}</p>
        @enderror

        <button type="submit">Enregistrer les modifications</button>
    </form>
</x-layout.app>
