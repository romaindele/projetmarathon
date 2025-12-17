<x-layout.app>

    <h1>Créer un article</h1>

    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <p>
            <label>Titre :</label><br>
            <input type="text" name="titre" required>
        </p>

        <p>
            <label>Résumé :</label><br>
            <textarea name="resume" required></textarea>
        </p>

        <p>
            <label>Texte :</label><br>
            <textarea name="texte" required></textarea>
        </p>

        <p>
            <label>Photo d’accroche :</label><br>
            <input type="file" name="image" required>
        </p>

        <p>
            <label>Média son :</label><br>
            <input type="file" name="media" required>
        </p>

        <p>
            <label>Rythme :</label><br>
            <select name="rythme_id" required>
                @foreach ($rythmes as $rythme)
                    <option value="{{ $rythme->id }}">{{ $rythme->libelle }}</option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Accessibilité :</label><br>
            <select name="accessibilite_id" required>
                @foreach ($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}">{{ $accessibilite->libelle }}</option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Conclusion :</label><br>
            <select name="conclusion_id" required>
                @foreach ($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}">{{ $conclusion->libelle }}</option>
                @endforeach
            </select>
        </p>

        <button type="submit">Créer l’article</button>
    </form>

</x-layout.app>
