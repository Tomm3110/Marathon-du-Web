@php use App\Models\Article; 
@endphp
@extends("layout.app")

@section('contenu')
    @if(session('success'))
        <div>
            ✅ {{ session('success') }}
        </div>
    @endif

    <h1>{{ $article->titre }}</h1>
    
    <p><strong>Auteur:</strong> {{ $article->editeur->name }}</p>
    
    @if($article->image)
        <img src="{{ asset($article->image) }}" width="500">
    @endif
    
    <h2>Résumé</h2>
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
    
    <h2>Commentaires</h2>
    @foreach($article->avis as $commentaire)
        <p><strong>{{ $commentaire->user->name }}</strong>: {{ $commentaire->contenu }}</p>
    @endforeach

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
        <form action="{{ route('home') }}" method="GET">
            <button type="submit">
                Accueil
            </button>
        </form>
    </div>


@endsection