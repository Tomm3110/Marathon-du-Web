@php use App\Models\Article;
     use App\Models\Avis;
@endphp
@extends("layout.app")

@section('contenu')
    @if(session('success'))
        <div>
            ✅ {{ session('success') }}
        </div>
    @endif

    <h1>{{ $article->titre }}</h1>

    @if(Auth::check() && $article->user_id === Auth::id())
        <a href="{{ route('article.edit', $article) }}">Modifier</a>
        <form action="{{ route('article.destroy', $article->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" onclick=" return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                Supprimer
            </button>
        </form>    @endif
    
    @if($article->created_at != $article->updated_at)
        <p><strong>Dernière modification:</strong> {{ $article->updated_at->format('d/m/Y H:i') }}</p>
    @endif

    <p><strong>Auteur:</strong> {{ $article->editeur->name }}</p>
    
    @if($article->image)
        <img src="{{ asset($article->image) }}" width="500">
    @endif
    
    <h2>Résumé</h2>
    <audio controls src="{{ asset($article->media)}}"></audio>
    <p>{{ $article->resume }}</p>
    
    <h2>Contenu</h2>
    <p>{{ $article->texte }}</p>
    
    
    <h2>Caractéristiques</h2>
    <ul>
        <li>Rythme: {{ $article->rythme->texte ?? 'N/A' }}</li>
        <li>Accessibilité: {{ $article->accessibilite->texte ?? 'N/A' }}</li>
    </ul>
    
    <p>Likes: {{ $article->likes->count() }}</p>

    <p>Lu {{ $article->nb_vues }} fois</p>

    
    <section>
        <h3>Avez-vous aimé cet article ?</h3>

        @auth
            @php
                $currentUser = $article->likes->where('id', Auth::id())->first();
                $voteValue = $currentUser ? $currentUser->pivot->nature : null;
            @endphp
            <div>
                <form action="{{ route('article.like', $article) }}" method="POST">
                    @csrf
                    <input type="hidden" name="is_like" value="1">
                    <button type="submit"
                            style="padding: 10px; cursor: pointer;
                    {{ $voteValue === 1 ? 'background-color: #4CAF50; color: white;' : 'background-color: #f0f0f0;' }}">
                        👍 J'aime
                    </button>
                </form>
                <form action="{{ route('article.like', $article) }}" method="POST">
                    @csrf
                    <input type="hidden" name="is_like" value="0">
                    <button type="submit"
                            style="padding: 10px; cursor: pointer;
                    {{ $voteValue === 0 ? 'background-color: #f44336; color: white;' : 'background-color: #f0f0f0;' }}">
                        👎 J'aime pas
                    </button>
                </form>
            </div>

        @else
            <p><a href="{{ route('login') }}">Connectez-vous</a> pour voter.</p>
        @endauth

        <p>Likes : {{ $article->likes->where('pivot.nature', 1)->count() }}</p>
        <p>Dislikes : {{ $article->likes->where('pivot.nature', 0)->count() }}</p>

    </section>

    <a href="{{ route('article.export', $article) }}">
        💾 Exporter en .md
    </a>

    <x-card-button-like :article="$article" />

    <section>
        <h2>Commentaires</h2>

        @if($article->avis->count() > 0)
            @foreach($article->avis as $commentaire)
                <x-card-commentaire :commentaire="$commentaire" />
            @endforeach
        @else
            <p>Aucun commentaire pour le moment.</p>
        @endif

        <hr>

        @auth
            <h3>Ajouter un commentaire</h3>
            <form action="{{ route('avis.store', $article) }}" method="POST">
                @csrf

                <div>
                    <label for="contenu">Votre commentaire :</label>
                    <textarea name="contenu" id="contenu" rows="4" required></textarea>
                    @error('contenu')
                        <p style="color: red;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit">Envoyer le commentaire</button>
            </form>
        @else
            <p>Vous devez être connecté pour commenter.</p>
        @endauth
    </section>


    @auth
        @if(Auth::id() === $article->user_id && !$article->en_ligne)
            <div class="brouillon-alert">
                <strong>Cet article est un Brouillon.</strong> Vous seul pouvez le voir.
                <form action="{{ route('article.activer', $article) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit">
                        Publier maintenant
                    </button>
                </form>
            </div>
        @endif
    @endauth

    <div class="accueil">
        <form action="{{ route('homepage') }}" method="GET">
            <button type="submit">
                Accueil
            </button>
        </form>
    </div>
@endsection