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
            <select name="rythme_id" id="rythme_id" required>
                <option value="">-- Choisir un rythme --</option>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" {{ old('rythme_id', $article->rythme_id) == $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->texte }}
                    </option>
                @endforeach
            </select>
    </div>

    <div>
        <label for="accessibilite_id">Accessibilité:</label>
            <select name="accessibilite_id" id="accessibilite_id" required>
                <option value="">-- Choisir une accessibilité --</option>
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}" {{ old('accessibilite_id', $article->accessibilite_id) == $accessibilite->id ? 'selected' : '' }}>
                        {{ $accessibilite->texte }}
                    </option>
                @endforeach
            </select>
    </div>

    <div>
        <label for="conclusion_id">Conclusion:</label>
            <select name="conclusion_id" id="conclusion_id" required>
                <option value="">-- Choisir une conclusion --</option>
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}" {{ old('conclusion_id', $article->conclusion_id) == $conclusion->id ? 'selected' : '' }}>
                        {{ $conclusion->texte }}
                    </option>
                @endforeach
            </select>
    </div>
        
        <button type="submit">Mettre à jour l'article</button>
        <a href="{{ route('article.show', $article) }}">Annuler</a>
    </form>
@endsection