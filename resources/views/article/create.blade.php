@extends("layout.app")

@section('contenu')
    <h1>Créer un article</h1>
    
    <form action="{{ route('article.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div>
            <label for="titre">Titre:</label>
            <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required>
            @error('titre')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="resume">Résumé:</label>
            <textarea name="resume" id="resume" required>{{ old('resume') }}</textarea>
            @error('resume')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="texte">Contenu:</label>
            <textarea name="texte" id="texte" required>{{ old('texte') }}</textarea>
            @error('texte')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="image">Image:</label>
            <input type="file" name="image" id="image" accept="image/*" required>
            @error('image')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="media">Media (URL):</label>
            <input type="text" name="media" id="media" value="{{ old('media') }}" required>
            @error('media')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label for="en_ligne">En ligne:</label>
            <input type="hidden" name="en_ligne" value="0">
            <input type="checkbox" name="en_ligne" id="en_ligne" value="1" {{ old('en_ligne') ? 'checked' : '' }}>
            @error('en_ligne')
                <p>{{ $message }}</p>
            @enderror
        </div>
        
        <div>
    <label for="rythme_id">Rythme:</label>
    <input type="number" name="rythme_id" id="rythme_id" value="1" required>
    </div>

    <div>
        <label for="accessibilite_id">Accessibilité:</label>
        <input type="number" name="accessibilite_id" id="accessibilite_id" value="1" required>
    </div>

    <div>
        <label for="conclusion_id">Conclusion:</label>
        <input type="number" name="conclusion_id" id="conclusion_id" value="1" required>
    </div>

            <button type="submit">Créer l'article</button>
    </form>
@endsection