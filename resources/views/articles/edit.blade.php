<x-layout.app>

    <h1>Modifier l’article</h1>

    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Titre</label>
        <input type="text" name="titre" value="{{ old('titre', $article->titre) }}" required>

        <label>Résumé</label>
        <textarea name="resume" required>{{ old('resume', $article->resume) }}</textarea>

        <label>Texte</label>
        <textarea name="texte" required>{{ old('texte', $article->texte) }}</textarea>

        <label>Photo d’accroche</label>
        <input type="file" name="photo">
        @if($article->image)
            <p>Photo actuelle :</p>
            <img src="{{ $article->image }}" width="150">
        @endif

        <label>Audio</label>
        <input type="file" name="audio">
        @if($article->media)
            <p>Audio actuel :</p>
            <audio controls src="{{ $article->media }}"></audio>
        @endif

        <label>Rythme</label>
        <select name="rythme_id" required>
            @foreach($rythmes as $rythme)
                <option value="{{ $rythme->id }}"
                        @selected($article->rythme_id == $rythme->id)>
                    {{ $rythme->texte }}
                </option>
            @endforeach
        </select>

        <label>Accessibilité</label>
        <select name="accessibilite_id" required>
            @foreach($accessibilites as $accessibilite)
                <option value="{{ $accessibilite->id }}"
                        @selected($article->accessibilite_id == $accessibilite->id)>
                    {{ $accessibilite->texte }}
                </option>
            @endforeach
        </select>

        <label>Conclusion</label>
        <select name="conclusion_id" required>
            @foreach($conclusions as $conclusion)
                <option value="{{ $conclusion->id }}"
                        @selected($article->conclusion_id == $conclusion->id)>
                    {{ $conclusion->texte }}
                </option>
            @endforeach
        </select>

        {{-- ACTIVATION --}}
        <div >
            <label>
                <input type="checkbox" name="en_ligne" value="1" @checked(old('en_ligne', $article->en_ligne))>
                <strong>Activer l'article (Visible par tous)</strong>
            </label>
        </div>

        <button type="submit">Enregistrer les modifications</button>
        <a href="{{ route('articles.show', $article) }}">
            Annuler
        </a>

    </form>

</x-layout.app>
