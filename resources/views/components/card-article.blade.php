@props(['article'])
<article class="grid-article">
    <h4>{{ $article->titre }}</h4>
    <div class="article-meta-small"> Par <a href="{{ route('user.show', $article->editeur) }}"> {{"@" . $article->editeur->name }} </a> • mis à jour le {{ $article->updated_at?->format('d/m/Y') ?? $article->created_at->format('d/m/Y')}}</div>
    @if ($article->image)
        <div class="grid-image">
            <img src="{{ asset($article->image) }}" alt="Disco">
        </div>
    @endif
    <p class="sidebar-excerpt"> {{ $article->resume }}</p>
    <a href="{{ route('article.show', $article->id) }}" class="read-more-small">Lire la suite ➝</a>
</article>
