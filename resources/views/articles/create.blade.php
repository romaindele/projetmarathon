<x-layout.app :title="'Créer un article'">

<section class="create">
    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div style="color:green">
            {{ session('success') }}
        </div>
    @endif

    <h1>Créer un article</h1>


    {{-- Lien vers la liste des articles --}}
    

    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Titre --}}
        <p>
            <label for="titre">Titre :</label><br>
            <input type="text" id="titre" name="titre" required>
        </p>

        {{-- Résumé --}}
        <p>
            <label for="resume">Résumé :</label><br>
            <textarea id="resume" name="resume" required></textarea>
        </p>

        {{-- Texte --}}
        <p>
            <label for="texte">Texte :</label><br>
            <textarea id="texte" name="texte" required></textarea>
        </p>

        {{-- Photo d’accroche --}}
        <p>
            <label for="image">Photo d’accroche :</label><br>
            <input type="file" id="image" name="image" accept="image/*" required>
        </p>

        {{-- Média son --}}
        <p>
            <label for="media">Média son :</label><br>
            <input type="file" id="media" name="media" accept="audio/*" required>
        </p>

        {{-- Rythme --}}
        <p>
            <label for="rythme_id">Rythme :</label><br>
            <select id="rythme_id" name="rythme_id" required>
                @foreach ($rythmes as $rythme)
                    <option value="{{ $rythme->id }}"
                            @if(old('rythme_id') == $rythme->id) selected @endif>
                        {{ $rythme->texte }}
                    </option>
                @endforeach
            </select>
        </p>

        {{-- Accessibilité --}}
        <p>
            <label for="accessibilite_id">Accessibilité :</label><br>
            <select id="accessibilite_id" name="accessibilite_id" required>
                @foreach ($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}"
                            @if(old('accessibilite_id') == $accessibilite->id) selected @endif>
                        {{ $accessibilite->texte }}
                    </option>
                @endforeach
            </select>
        </p>

        {{-- Conclusion --}}
        <p>
            <label for="conclusion_id">Conclusion :</label><br>
            <select id="conclusion_id" name="conclusion_id" required>
                @foreach ($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}"
                            @if(old('conclusion_id') == $conclusion->id) selected @endif>
                        {{ $conclusion->texte }}
                    </option>
                @endforeach
            </select>
        </p>
        {{-- Activation (En ligne) --}}
        <p>
            <input type="checkbox" id="en_ligne" name="en_ligne" value="1" {{ old('en_ligne') ? 'checked' : '' }}>
            <label for="en_ligne"><strong>Activer l'article</strong> (le rendre visible par tous)</label>
            <br>
            <small style="color: #666;">Si décoché, vous seul pourrez voir cet article.</small>
        </p>

        {{-- Bouton de soumission --}}
        <button type="submit">Créer l’article</button>
    </form>
    <div class="plusarticle">
        <a href="{{ route('articles.index') }}" class="j">⬅ Retour à la liste des articles</a>
    </div>

    </section>
</x-layout.app>
