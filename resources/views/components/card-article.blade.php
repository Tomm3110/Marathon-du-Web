@props(['article'])
<article class="card-article">
    @if ($article->image)
        <div class="card-article-image">
            <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
        </div>
    @endif
    
    <div class="card-article-content">
        <h4>{{ $article->titre }}</h4>
        <p class="card-article-excerpt">{{ $article->resume }}</p>
        <div class="card-article-meta">Par @{{ $article->user_id }} • Tout a déjà été raconté sur le disco. Ou presque.</div>
        <a href="{{ route('article.show', $article->id) }}" class="read-more-small">Continuer vers la suite ➝</a>
    </div>
</article>
