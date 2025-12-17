@php use App\Models\Article; 
@endphp
@extends("layout.app")

@section('contenu')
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
    <hr>
@endsection