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
        <textarea name="texte" rows="6" required>{{ old('texte', $article->texte) }}</textarea>

        <label>Photo d’accroche</label>
        <input type="file" name="photo" required>

        <label>Média son</label>
        <input type="file" name="audio" required>

        <label>Rythme</label>
        <select name="rythme" required>
            <option value="lent" @selected($article->rythme === 'lent')>Lent</option>
            <option value="modere" @selected($article->rythme === 'modere')>Modéré</option>
            <option value="rapide" @selected($article->rythme === 'rapide')>Rapide</option>
        </select>

        <label>Accessibilité</label>
        <select name="accessibilite" required>
            <option value="facile" @selected($article->accessibilite === 'facile')>Facile</option>
            <option value="moyenne" @selected($article->accessibilite === 'moyenne')>Moyenne</option>
            <option value="avancee" @selected($article->accessibilite === 'avancee')>Avancée</option>
        </select>

        <label>Conclusion</label>
        <select name="conclusion" required>
            <option value="ouverte" @selected($article->conclusion === 'ouverte')>Ouverte</option>
            <option value="fermee" @selected($article->conclusion === 'fermee')>Fermée</option>
        </select>

        <button type="submit">Enregistrer les modifications</button>
    </form>

</x-layout.app>

