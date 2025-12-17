@extends("layout.app")

@section('contenu')
    <h1>Modifier l'article</h1>
    
    <form action="{{ route('article.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div>
            <label for="titre">Titre:</label>
            <input type="text" name="titre" id="titre" value="{{ old('titre', $article->titre) }}" required>
            @error('titre')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="resume">Résumé:</label>
            <textarea name="resume" id="resume" required>{{ old('resume', $article->resume) }}</textarea>
            @error('resume')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="texte">Contenu:</label>
            <textarea name="texte" id="texte" required>{{ old('texte', $article->texte) }}</textarea>
            @error('texte')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="image">Nouvelle image (optionnel):</label>
            @if($article->image)
                <p>Image actuelle:</p>
                <img src="{{ asset($article->image) }}" width="200">
            @endif
            <input type="file" name="image" id="image" accept="image/*">
            @error('image')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="media">Media (URL):</label>
            <input type="text" name="media" id="media" value="{{ old('media', $article->media) }}" required>
            @error('media')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="rythme_id">Rythme:</label>
            <input type="number" name="rythme_id" id="rythme_id" value="{{ old('rythme_id', $article->rythme_id) }}" required>
            @error('rythme_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="accessibilite_id">Accessibilité:</label>
            <input type="number" name="accessibilite_id" id="accessibilite_id" value="{{ old('accessibilite_id', $article->accessibilite_id) }}" required>
            @error('accessibilite_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="conclusion_id">Conclusion:</label>
            <input type="number" name="conclusion_id" id="conclusion_id" value="{{ old('conclusion_id', $article->conclusion_id) }}" required>
            @error('conclusion_id')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="en_ligne">En ligne:</label>
            <input type="checkbox" name="en_ligne" id="en_ligne" value="1" {{ old('en_ligne', $article->en_ligne) ? 'checked' : '' }}>
            @error('en_ligne')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <button type="submit">Mettre à jour l'article</button>
        <a href="{{ route('article.show', $article) }}">Annuler</a>
    </form>
@endsection